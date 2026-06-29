<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class TransactionCheckController extends Controller
{
    /**
     * Service transaksi di-inject otomatis.
     */
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    /**
     * Menampilkan form cek transaksi.
     */
    public function index(): View
    {
        return view(
            'pages.public.transaction-check',
            $this->viewData()
        );
    }

    /**
     * Mencari transaksi menggunakan invoice dan email.
     */
    public function search(Request $request): View
    {
        $validated =
            $request->validate(
                [
                    'invoice_code' => [
                        'required',
                        'string',
                        'max:80',
                    ],

                    'customer_email' => [
                        'required',
                        'email',
                        'max:255',
                    ],
                ],
                [
                    'invoice_code.required' =>
                        'Nomor invoice wajib diisi.',

                    'invoice_code.max' =>
                        'Nomor invoice maksimal terdiri dari 80 karakter.',

                    'customer_email.required' =>
                        'Email transaksi wajib diisi.',

                    'customer_email.email' =>
                        'Format email belum valid.',

                    'customer_email.max' =>
                        'Email maksimal terdiri dari 255 karakter.',
                ]
            );

        $transaction =
            $this
                ->transactionService
                ->findPublicTransaction(
                    invoiceCode:
                        $validated['invoice_code'],

                    customerEmail:
                        $validated['customer_email'],
                );

        if (! $transaction) {
            return view(
                'pages.public.transaction-check',
                $this->viewData(
                    transaction:
                        null,

                    notFound:
                        true,
                )
            );
        }

        return view(
            'pages.public.transaction-check',
            $this->viewData(
                transaction:
                    $transaction,

                notFound:
                    false,
            )
        );
    }

    /**
     * Menyiapkan semua data untuk halaman cek transaksi.
     *
     * @return array<string, mixed>
     */
    private function viewData(
        ?Transaction $transaction = null,
        bool $notFound = false
    ): array {
        $effectiveStatus =
            null;

        $statusMeta =
            null;

        $isLocallyExpired =
            false;

        $canPay =
            false;

        $payment =
            null;

        $paymentUrl =
            null;

        $snapToken =
            null;

        $paymentStatusUrl =
            null;

        $remainingSeconds =
            0;

        $invoice =
            null;

        $timeline =
            [];

        $resumePayment = [
            'can_resume' =>
                false,

            'snap_token' =>
                null,

            'payment_url' =>
                null,
        ];

        if ($transaction instanceof Transaction) {
            $payment =
                $transaction->payment instanceof Payment
                    ? $transaction->payment
                    : null;

            $isLocallyExpired =
                $transaction->isPending()
                &&
                $transaction->expires_at?->isPast();

            $effectiveStatus =
                $isLocallyExpired
                    ? Transaction::STATUS_EXPIRED
                    : $transaction->status;

            $statusMeta =
                $this->statusMeta(
                    status:
                        $effectiveStatus,
                );

            $paymentUrl =
                $this->firstFilledString([
                    $transaction->payment_url,
                    $payment?->payment_url,
                ]);

            $snapToken =
                $this->storedSnapToken(
                    payment:
                        $payment,
                );

            $paymentStatusUrl =
                $this->paymentStatusUrl(
                    transaction:
                        $transaction,
                );

            $remainingSeconds =
                $this->remainingSeconds(
                    transaction:
                        $transaction,
                );

            $canPay =
                $transaction->isPending()
                &&
                ! $isLocallyExpired
                &&
                ! $transaction->isWalletPayment()
                &&
                $paymentStatusUrl !== null;

            $resumePayment = [
                'can_resume' =>
                    $canPay
                    &&
                    (
                        $snapToken !== null
                        ||
                        $paymentUrl !== null
                    ),

                'snap_token' =>
                    $snapToken,

                'payment_url' =>
                    $paymentUrl,
            ];

            $invoice =
                $this->invoiceViewData(
                    transaction:
                        $transaction,

                    payment:
                        $payment,

                    effectiveStatus:
                        $effectiveStatus,
                );

            $timeline =
                $this->timelineViewData(
                    transaction:
                        $transaction,
                );
        }

        return [
            'title' =>
                'Cek Transaksi - IBAYSTORE',

            'transaction' =>
                $transaction,

            'payment' =>
                $payment,

            'invoice' =>
                $invoice,

            'timeline' =>
                $timeline,

            'statusMeta' =>
                $statusMeta,

            'effectiveStatus' =>
                $effectiveStatus,

            'isLocallyExpired' =>
                $isLocallyExpired,

            'canPay' =>
                $canPay,

            'resumePayment' =>
                $resumePayment,

            'paymentStatusUrl' =>
                $paymentStatusUrl,

            'remainingSeconds' =>
                $remainingSeconds,

            'notFound' =>
                $notFound,
        ];
    }

    /**
     * Data invoice aman untuk view.
     *
     * @return array<string, mixed>
     */
    private function invoiceViewData(
        Transaction $transaction,
        ?Payment $payment,
        string $effectiveStatus
    ): array {
        return [
            'invoice_code' =>
                $transaction->invoice_code,

            'status' =>
                $effectiveStatus,

            'game_name' =>
                $transaction->game?->name
                ??
                'Game',

            'game_icon' =>
                $transaction->game?->icon
                ??
                '🎮',

            'product_name' =>
                $transaction->product?->name
                ??
                'Produk Top Up',

            'player_id' =>
                $transaction->player_id,

            'server_id' =>
                $transaction->server_id,

            'customer_email' =>
                $transaction->customer_email,

            'payment_method_label' =>
                $transaction->paymentMethodLabel(),

            'payment_provider' =>
                $payment?->provider,

            'provider_transaction_id' =>
                $payment?->provider_transaction_id,

            'subtotal' =>
                (float) $transaction->subtotal,

            'admin_fee' =>
                (float) $transaction->admin_fee,

            'discount_amount' =>
                (float) $transaction->discount_amount,

            'total_price' =>
                (float) $transaction->total_price,

            'voucher_code' =>
                $transaction->voucher_code,

            'is_wallet_payment' =>
                $transaction->isWalletPayment(),

            'created_at_label' =>
                $transaction
                    ->created_at
                    ?->format(
                        'd M Y, H:i'
                    ),

            'expires_at_label' =>
                $transaction
                    ->expires_at
                    ?->format(
                        'd M Y, H:i'
                    ),

            'paid_at_label' =>
                $transaction
                    ->paid_at
                    ?->format(
                        'd M Y, H:i'
                    ),
        ];
    }

    /**
     * Timeline transaksi.
     *
     * @return array<int, array<string, mixed>>
     */
    private function timelineViewData(Transaction $transaction): array
    {
        return $transaction
            ->logs
            ->sortByDesc(
                'created_at'
            )
            ->map(
                fn (mixed $log): array => [
                    'event' =>
                        $log->event,

                    'from_status' =>
                        $log->from_status,

                    'to_status' =>
                        $log->to_status,

                    'message' =>
                        $log->message,

                    'created_at_label' =>
                        $log
                            ->created_at
                            ?->format(
                                'd M Y, H:i:s'
                            ),
                ]
            )
            ->values()
            ->all();
    }

    /**
     * Menyiapkan tampilan status transaksi.
     *
     * @return array<string, string>
     */
    private function statusMeta(string $status): array
    {
        return match ($status) {
            Transaction::STATUS_PAID => [
                'label' =>
                    'Pembayaran Diterima',

                'description' =>
                    'Pembayaran berhasil diterima dan pesanan akan segera diproses.',

                'icon' =>
                    '✅',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',

                'hero_class' =>
                    'from-green-600/25 via-emerald-800/15 to-slate-950',
            ],

            Transaction::STATUS_PROCESSING => [
                'label' =>
                    'Sedang Diproses',

                'description' =>
                    'Pesanan sedang dikirim menuju provider top up.',

                'icon' =>
                    '⚙️',

                'class' =>
                    'border-blue-500/20 bg-blue-500/10 text-blue-300',

                'hero_class' =>
                    'from-blue-600/25 via-cyan-800/15 to-slate-950',
            ],

            Transaction::STATUS_SUCCESS => [
                'label' =>
                    'Top Up Berhasil',

                'description' =>
                    'Pesanan berhasil dikirim menuju akun tujuan.',

                'icon' =>
                    '🎉',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',

                'hero_class' =>
                    'from-green-600/25 via-emerald-800/15 to-slate-950',
            ],

            Transaction::STATUS_FAILED => [
                'label' =>
                    'Transaksi Gagal',

                'description' =>
                    'Pesanan gagal diproses. Silakan hubungi customer support.',

                'icon' =>
                    '❌',

                'class' =>
                    'border-red-500/20 bg-red-500/10 text-red-300',

                'hero_class' =>
                    'from-red-600/25 via-rose-800/15 to-slate-950',
            ],

            Transaction::STATUS_EXPIRED => [
                'label' =>
                    'Invoice Kedaluwarsa',

                'description' =>
                    'Batas waktu pembayaran telah berakhir. Silakan buat transaksi baru.',

                'icon' =>
                    '⌛',

                'class' =>
                    'border-orange-500/20 bg-orange-500/10 text-orange-300',

                'hero_class' =>
                    'from-orange-600/25 via-amber-800/15 to-slate-950',
            ],

            Transaction::STATUS_CANCELLED => [
                'label' =>
                    'Dibatalkan',

                'description' =>
                    'Transaksi telah dibatalkan.',

                'icon' =>
                    '🚫',

                'class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',

                'hero_class' =>
                    'from-gray-600/25 via-slate-800/15 to-slate-950',
            ],

            Transaction::STATUS_REFUNDED => [
                'label' =>
                    'Dana Dikembalikan',

                'description' =>
                    'Dana transaksi telah dikembalikan.',

                'icon' =>
                    '💸',

                'class' =>
                    'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

                'hero_class' =>
                    'from-cyan-600/25 via-sky-800/15 to-slate-950',
            ],

            default => [
                'label' =>
                    'Menunggu Pembayaran',

                'description' =>
                    'Invoice berhasil dibuat dan masih menunggu pembayaran.',

                'icon' =>
                    '⏳',

                'class' =>
                    'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

                'hero_class' =>
                    'from-violet-600/25 via-indigo-800/15 to-slate-950',
            ],
        };
    }

    /**
     * Mengambil Snap Token dari metadata payment.
     */
    private function storedSnapToken(?Payment $payment): ?string
    {
        if (! $payment instanceof Payment) {
            return null;
        }

        return $this->nullableTrimmedString(
            value:
                data_get(
                    $payment->metadata_json,
                    'midtrans.snap_token'
                )
        );
    }

    /**
     * URL halaman status pembayaran dengan token aman.
     */
    private function paymentStatusUrl(Transaction $transaction): ?string
    {
        if (! Route::has('payment.status')) {
            return null;
        }

        return route(
            'payment.status',
            [
                'invoice' =>
                    $transaction->invoice_code,

                'token' =>
                    $transaction->guest_token,
            ]
        );
    }

    /**
     * Menghitung sisa waktu invoice.
     */
    private function remainingSeconds(Transaction $transaction): int
    {
        if (! $transaction->expires_at) {
            return 0;
        }

        if ($transaction->expires_at->isPast()) {
            return 0;
        }

        return now()
            ->diffInSeconds(
                $transaction->expires_at
            );
    }

    /**
     * Mengambil string pertama yang tidak kosong.
     *
     * @param array<int, mixed> $values
     */
    private function firstFilledString(array $values): ?string
    {
        foreach ($values as $value) {
            $normalized =
                $this->nullableTrimmedString(
                    value:
                        $value
                );

            if ($normalized !== null) {
                return $normalized;
            }
        }

        return null;
    }

    /**
     * String kosong menjadi null.
     */
    private function nullableTrimmedString(mixed $value): ?string
    {
        $normalized =
            trim(
                (string) $value
            );

        return $normalized !== ''
            ? $normalized
            : null;
    }
}
