<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Transaction;
use App\Models\User;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class TransactionService
{
    /**
     * Repository transaksi di-inject melalui service container.
     */
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
    ) {
    }

    /**
     * Membuat transaksi guest atau user login.
     *
     * @param array<string, mixed> $payload
     *
     * @throws ValidationException
     */
    public function createCheckout(
        array $payload,
        ?User $user = null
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
                'product_id' => 'Produk tidak ditemukan atau sedang tidak aktif.',
            ]);
        }

        if (! $product->game || ! $product->game->is_active) {
            throw ValidationException::withMessages([
                'product_id' => 'Game untuk produk ini sedang tidak aktif.',
            ]);
        }

        if (! $product->game->category || ! $product->game->category->is_active) {
            throw ValidationException::withMessages([
                'product_id' => 'Kategori game sedang tidak aktif.',
            ]);
        }

        $price = $product
            ->prices()
            ->available()
            ->where(
                'price_type',
                'regular'
            )
            ->latest('id')
            ->first();

        if (! $price instanceof ProductPrice) {
            throw ValidationException::withMessages([
                'product_id' => 'Harga regular produk tidak ditemukan atau sedang tidak aktif.',
            ]);
        }

        $paymentMethod = PaymentMethod::query()
            ->active()
            ->whereKey(
                $payload['payment_method_id']
            )
            ->first();

        if (! $paymentMethod) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'Metode pembayaran tidak ditemukan atau sedang tidak aktif.',
            ]);
        }

        $this->validateServerId(
            $product,
            $payload
        );

        $subtotal = (float) $price->selling_price;

        $this->validatePaymentLimit(
            $paymentMethod,
            $subtotal
        );

        $adminFee = $paymentMethod->calculateFee(
            $subtotal
        );

        $discountAmount = 0;

        $totalPrice = max(
            $subtotal + $adminFee - $discountAmount,
            0
        );

        $expiresAt = now()->addHours(24);

        $invoiceCode = $this->generateInvoiceCode();

        $guestToken = Str::random(64);

        return $this
            ->transactionRepository
            ->createWithPayment(
                transactionData: [
                    'invoice_code' => $invoiceCode,
                    'guest_token' => $guestToken,
                    'user_id' => $user?->id,
                    'game_id' => $product->game_id,
                    'product_id' => $product->id,
                    'payment_method_id' => $paymentMethod->id,
                    'player_id' => trim(
                        (string) $payload['player_id']
                    ),
                    'server_id' => filled(
                        $payload['server_id'] ?? null
                    )
                        ? trim(
                            (string) $payload['server_id']
                        )
                        : null,
                    'customer_email' => strtolower(
                        trim(
                            (string) $payload['customer_email']
                        )
                    ),
                    'subtotal' => $subtotal,
                    'admin_fee' => $adminFee,
                    'discount_amount' => $discountAmount,
                    'total_price' => $totalPrice,
                    'status' => Transaction::STATUS_PENDING,
                    'payment_method_code' => $paymentMethod->code,
                    'payment_url' => null,
                    'metadata_json' => [
                        'game' => [
                            'id' => $product->game->id,
                            'name' => $product->game->name,
                            'slug' => $product->game->slug,
                            'icon' => $product->game->icon,
                        ],

                        'product' => [
                            'id' => $product->id,
                            'sku' => $product->sku,
                            'provider_sku' => $product->provider_sku,
                            'name' => $product->name,
                            'description' => $product->description,
                        ],

                        'price' => [
                            'price_type' => $price->price_type,
                            'cost_price' => (float) $price->cost_price,
                            'selling_price' => $subtotal,
                            'original_price' => $price->original_price
                                ? (float) $price->original_price
                                : null,
                        ],

                        'payment_method' => [
                            'id' => $paymentMethod->id,
                            'code' => $paymentMethod->code,
                            'name' => $paymentMethod->name,
                            'provider' => $paymentMethod->provider,
                            'provider_code' => $paymentMethod->provider_code,
                            'fee_type' => $paymentMethod->fee_type,
                            'fee_amount' => (float) $paymentMethod->fee_amount,
                        ],
                    ],
                    'expires_at' => $expiresAt,
                ],

                paymentData: [
                    'payment_method_id' => $paymentMethod->id,
                    'provider' => $paymentMethod->provider,
                    'provider_reference' => null,
                    'provider_transaction_id' => null,
                    'status' => Payment::STATUS_PENDING,
                    'amount' => $subtotal,
                    'fee_amount' => $adminFee,
                    'total_amount' => $totalPrice,
                    'payment_url' => null,
                    'metadata_json' => [
                        'payment_method_code' => $paymentMethod->code,
                        'provider_code' => $paymentMethod->provider_code,
                    ],
                    'expired_at' => $expiresAt,
                ],

                logData: [
                    'event' => 'transaction_created',
                    'from_status' => null,
                    'to_status' => Transaction::STATUS_PENDING,
                    'message' => 'Invoice transaksi berhasil dibuat dan sedang menunggu pembayaran.',
                    'context_json' => [
                        'payment_status' => Payment::STATUS_PENDING,
                    ],
                ],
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
                invoiceCode: $invoiceCode,
                guestToken: $guestToken,
            );
    }

    /**
     * Mengambil transaksi berdasarkan invoice dan email.
     *
     * Digunakan pada halaman cek transaksi publik.
     */
    public function findPublicTransaction(
        string $invoiceCode,
        string $customerEmail
    ): ?Transaction {
        return $this
            ->transactionRepository
            ->findByInvoiceAndEmail(
                invoiceCode: $invoiceCode,
                customerEmail: $customerEmail,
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
            $product->game->requires_server &&
            blank($payload['server_id'] ?? null)
        ) {
            throw ValidationException::withMessages([
                'server_id' => 'Server ID, Zone ID, atau tagline wajib diisi untuk game ini.',
            ]);
        }
    }

    /**
     * Validasi batas minimal dan maksimal metode pembayaran.
     *
     * @throws ValidationException
     */
    private function validatePaymentLimit(
        PaymentMethod $paymentMethod,
        float $subtotal
    ): void {
        if (
            $paymentMethod->min_amount !== null &&
            $subtotal < (float) $paymentMethod->min_amount
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'Nominal transaksi belum memenuhi minimal pembayaran '.$paymentMethod->name.'.',
            ]);
        }

        if (
            $paymentMethod->max_amount !== null &&
            $subtotal > (float) $paymentMethod->max_amount
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'Nominal transaksi melebihi batas maksimal pembayaran '.$paymentMethod->name.'.',
            ]);
        }
    }

    /**
     * Membuat kode invoice unik.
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
