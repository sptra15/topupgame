<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    /**
     * Service dan repository di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
        private readonly VoucherService $voucherService,
        private readonly ProductPricingService $productPricingService,
    ) {
    }

    /**
     * Membuat transaksi checkout guest atau user login.
     *
     * @param array<string, mixed> $payload
     *
     * @throws ValidationException
     */
    public function createCheckout(
        array $payload,
        ?User $user = null
    ): Transaction {
        return DB::transaction(
            function () use (
                $payload,
                $user
            ): Transaction {
                $product = Product::query()
                    ->with([
                        'game.category',
                    ])
                    ->whereKey(
                        $payload['product_id']
                    )
                    ->where(
                        'is_active',
                        true
                    )
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'product_id' =>
                            'Produk tidak ditemukan atau sedang tidak aktif.',
                    ]);
                }

                if (
                    ! $product->game
                    || ! $product->game->is_active
                ) {
                    throw ValidationException::withMessages([
                        'product_id' =>
                            'Game untuk produk ini sedang tidak aktif.',
                    ]);
                }

                if (
                    ! $product->game->category
                    || ! $product->game->category->is_active
                ) {
                    throw ValidationException::withMessages([
                        'product_id' =>
                            'Kategori game sedang tidak aktif.',
                    ]);
                }

                /**
                 * Pemilihan harga terpusat:
                 * - guest / user → regular
                 * - member aktif → member jika tersedia
                 * - fallback → regular
                 */
                $resolvedPrice = $this
                    ->productPricingService
                    ->resolveForUser(
                        product:
                            $product,

                        user:
                            $user,
                    );

                $price = $resolvedPrice[
                    'price'
                ];

                $priceType = $resolvedPrice[
                    'price_type'
                ];

                $isMemberPrice = $resolvedPrice[
                    'is_member_price'
                ];

                $paymentMethod = PaymentMethod::query()
                    ->active()
                    ->whereKey(
                        $payload['payment_method_id']
                    )
                    ->first();

                if (! $paymentMethod) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Metode pembayaran tidak ditemukan atau sedang tidak aktif.',
                    ]);
                }

                $this->validateServerId(
                    product:
                        $product,

                    payload:
                        $payload,
                );

                $customerEmail = Str::lower(
                    trim(
                        (string) $payload[
                            'customer_email'
                        ]
                    )
                );

                $subtotal = (float) $price
                    ->selling_price;

                $this->validatePaymentLimit(
                    paymentMethod:
                        $paymentMethod,

                    subtotal:
                        $subtotal,
                );

                $adminFee = $paymentMethod
                    ->calculateFee(
                        $subtotal
                    );

                /**
                 * Voucher tetap opsional.
                 */
                $voucherEvaluation = $this
                    ->voucherService
                    ->evaluate(
                        voucherCode:
                            $payload['voucher_code']
                            ?? null,

                        user:
                            $user,

                        customerEmail:
                            $customerEmail,

                        subtotal:
                            $subtotal,

                        lockForUpdate:
                            true,
                    );

                $voucher = $voucherEvaluation[
                    'voucher'
                ];

                $discountAmount = (float) (
                    $voucherEvaluation[
                        'discount_amount'
                    ]
                    ?? 0
                );

                $netProductAmount = max(
                    $subtotal
                    - $discountAmount,
                    0
                );

                $totalPrice = max(
                    $netProductAmount
                    + $adminFee,
                    0
                );

                $expiresAt = now()
                    ->addHours(24);

                $transaction = $this
                    ->transactionRepository
                    ->createWithPayment(
                        transactionData: [
                            'invoice_code' =>
                                $this->generateInvoiceCode(),

                            'guest_token' =>
                                Str::random(64),

                            'user_id' =>
                                $user?->id,

                            'game_id' =>
                                $product->game_id,

                            'product_id' =>
                                $product->id,

                            'payment_method_id' =>
                                $paymentMethod->id,

                            'voucher_id' =>
                                $voucher?->id,

                            'voucher_code' =>
                                $voucher?->code,

                            'player_id' =>
                                trim(
                                    (string) $payload[
                                        'player_id'
                                    ]
                                ),

                            'server_id' =>
                                filled(
                                    $payload[
                                        'server_id'
                                    ]
                                    ?? null
                                )
                                    ? trim(
                                        (string) $payload[
                                            'server_id'
                                        ]
                                    )
                                    : null,

                            'customer_email' =>
                                $customerEmail,

                            'subtotal' =>
                                $subtotal,

                            'admin_fee' =>
                                $adminFee,

                            'discount_amount' =>
                                $discountAmount,

                            'total_price' =>
                                $totalPrice,

                            'status' =>
                                Transaction::STATUS_PENDING,

                            'payment_method_code' =>
                                $paymentMethod->code,

                            'payment_url' =>
                                null,

                            'metadata_json' => [
                                'customer' => [
                                    'user_id' =>
                                        $user?->id,

                                    'membership_status' =>
                                        $user?->membership_status
                                        ?? 'guest',

                                    'is_member_price' =>
                                        $isMemberPrice,
                                ],

                                'game' => [
                                    'id' =>
                                        $product->game->id,

                                    'name' =>
                                        $product->game->name,

                                    'slug' =>
                                        $product->game->slug,

                                    'icon' =>
                                        $product->game->icon,
                                ],

                                'product' => [
                                    'id' =>
                                        $product->id,

                                    'sku' =>
                                        $product->sku,

                                    'provider_sku' =>
                                        $product->provider_sku,

                                    'name' =>
                                        $product->name,

                                    'description' =>
                                        $product->description,
                                ],

                                'price' => [
                                    'price_type' =>
                                        $priceType,

                                    'is_member_price' =>
                                        $isMemberPrice,

                                    'cost_price' =>
                                        (float) $price
                                            ->cost_price,

                                    'selling_price' =>
                                        $subtotal,

                                    'original_price' =>
                                        $price
                                            ->original_price
                                            ? (float) $price
                                                ->original_price
                                            : null,
                                ],

                                'payment_method' => [
                                    'id' =>
                                        $paymentMethod->id,

                                    'code' =>
                                        $paymentMethod->code,

                                    'name' =>
                                        $paymentMethod->name,

                                    'provider' =>
                                        $paymentMethod->provider,

                                    'provider_code' =>
                                        $paymentMethod->provider_code,

                                    'fee_type' =>
                                        $paymentMethod->fee_type,

                                    'fee_amount' =>
                                        (float) $paymentMethod
                                            ->fee_amount,
                                ],

                                'voucher' =>
                                    $this->voucherSnapshot(
                                        voucher:
                                            $voucher,

                                        discountAmount:
                                            $discountAmount,
                                    ),
                            ],

                            'expires_at' =>
                                $expiresAt,
                        ],

                        paymentData: [
                            'payment_method_id' =>
                                $paymentMethod->id,

                            'provider' =>
                                $paymentMethod->provider,

                            'provider_reference' =>
                                null,

                            'provider_transaction_id' =>
                                null,

                            'status' =>
                                Payment::STATUS_PENDING,

                            'amount' =>
                                $netProductAmount,

                            'fee_amount' =>
                                $adminFee,

                            'total_amount' =>
                                $totalPrice,

                            'payment_url' =>
                                null,

                            'metadata_json' => [
                                'payment_method_code' =>
                                    $paymentMethod->code,

                                'provider_code' =>
                                    $paymentMethod->provider_code,

                                'price_type' =>
                                    $priceType,

                                'is_member_price' =>
                                    $isMemberPrice,

                                'subtotal_before_discount' =>
                                    $subtotal,

                                'discount_amount' =>
                                    $discountAmount,

                                'voucher_code' =>
                                    $voucher?->code,
                            ],

                            'expired_at' =>
                                $expiresAt,
                        ],

                        logData: [
                            'event' =>
                                'transaction_created',

                            'from_status' =>
                                null,

                            'to_status' =>
                                Transaction::STATUS_PENDING,

                            'message' =>
                                $this->transactionCreatedMessage(
                                    voucher:
                                        $voucher,

                                    isMemberPrice:
                                        $isMemberPrice,
                                ),

                            'context_json' => [
                                'payment_status' =>
                                    Payment::STATUS_PENDING,

                                'price_type' =>
                                    $priceType,

                                'is_member_price' =>
                                    $isMemberPrice,

                                'voucher_code' =>
                                    $voucher?->code,

                                'discount_amount' =>
                                    $discountAmount,
                            ],
                        ],
                    );

                $this
                    ->voucherService
                    ->recordRedemption(
                        evaluation:
                            $voucherEvaluation,

                        transaction:
                            $transaction,

                        user:
                            $user,
                    );

                return $transaction->fresh([
                    'game.category',
                    'product',
                    'paymentMethod',
                    'payment',
                    'voucher',
                    'voucherRedemption',
                    'logs',
                ]);
            }
        );
    }

    /**
     * Mengambil transaksi guest menggunakan invoice dan token.
     */
    public function findGuestTransaction(
        string $invoiceCode,
        string $guestToken
    ): ?Transaction {
        return $this
            ->transactionRepository
            ->findByInvoiceAndGuestToken(
                invoiceCode:
                    $invoiceCode,

                guestToken:
                    $guestToken,
            );
    }

    /**
     * Mengambil transaksi publik menggunakan invoice dan email.
     */
    public function findPublicTransaction(
        string $invoiceCode,
        string $customerEmail
    ): ?Transaction {
        return $this
            ->transactionRepository
            ->findByInvoiceAndEmail(
                invoiceCode:
                    $invoiceCode,

                customerEmail:
                    $customerEmail,
            );
    }

    /**
     * Validasi server ID berdasarkan konfigurasi game.
     *
     * @param array<string, mixed> $payload
     *
     * @throws ValidationException
     */
    private function validateServerId(
        Product $product,
        array $payload
    ): void {
        if (
            $product->game->requires_server
            && blank(
                $payload['server_id']
                ?? null
            )
        ) {
            throw ValidationException::withMessages([
                'server_id' =>
                    'Server ID, Zone ID, atau tagline wajib diisi untuk game ini.',
            ]);
        }
    }

    /**
     * Validasi batas payment method.
     *
     * @throws ValidationException
     */
    private function validatePaymentLimit(
        PaymentMethod $paymentMethod,
        float $subtotal
    ): void {
        if (
            $paymentMethod->min_amount !== null
            && $subtotal
                < (float) $paymentMethod->min_amount
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Nominal transaksi belum memenuhi minimal pembayaran '
                    .$paymentMethod->name
                    .'.',
            ]);
        }

        if (
            $paymentMethod->max_amount !== null
            && $subtotal
                > (float) $paymentMethod->max_amount
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Nominal transaksi melebihi batas maksimal pembayaran '
                    .$paymentMethod->name
                    .'.',
            ]);
        }
    }

    /**
     * Snapshot voucher untuk histori transaksi.
     *
     * @return array<string, mixed>|null
     */
    private function voucherSnapshot(
        ?Voucher $voucher,
        float $discountAmount
    ): ?array {
        if (! $voucher) {
            return null;
        }

        return [
            'id' =>
                $voucher->id,

            'code' =>
                $voucher->code,

            'name' =>
                $voucher->name,

            'audience' =>
                $voucher->audience,

            'discount_type' =>
                $voucher->discount_type,

            'discount_value' =>
                (float) $voucher
                    ->discount_value,

            'max_discount' =>
                $voucher->max_discount !== null
                    ? (float) $voucher
                        ->max_discount
                    : null,

            'discount_amount' =>
                $discountAmount,
        ];
    }

    /**
     * Pesan log transaksi.
     */
    private function transactionCreatedMessage(
        ?Voucher $voucher,
        bool $isMemberPrice
    ): string {
        if (
            $voucher instanceof Voucher
            && $isMemberPrice
        ) {
            return 'Invoice berhasil dibuat menggunakan harga member dan voucher '
                .$voucher->code
                .'.';
        }

        if ($voucher instanceof Voucher) {
            return 'Invoice berhasil dibuat menggunakan voucher '
                .$voucher->code
                .'.';
        }

        if ($isMemberPrice) {
            return 'Invoice berhasil dibuat menggunakan harga khusus member.';
        }

        return 'Invoice berhasil dibuat dan sedang menunggu pembayaran.';
    }

    /**
     * Membuat invoice unik.
     */
    private function generateInvoiceCode(): string
    {
        do {
            $invoiceCode = 'INV-'
                .now()->format('Ymd')
                .'-'
                .Str::upper(
                    Str::random(8)
                );
        } while (
            Transaction::query()
                ->where(
                    'invoice_code',
                    $invoiceCode
                )
                ->exists()
        );

        return $invoiceCode;
    }
}
