<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use App\Support\MidtransSnapChannel;
use App\Support\SystemSettingManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class TransactionService
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
        private readonly VoucherService $voucherService,
        private readonly ProductPricingService $productPricingService,
        private readonly WalletCheckoutService $walletCheckoutService,
    ) {
    }

    /**
     * Membuat transaksi checkout untuk guest atau customer login.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function createCheckout(array $payload, ?User $user = null): Transaction
    {
        return DB::transaction(function () use ($payload, $user): Transaction {
            $product = $this->resolveProduct((int) $payload['product_id']);

            $resolvedPrice = $this->productPricingService->resolveForUser(
                product: $product,
                user: $user,
            );

            $price = $resolvedPrice['price'];
            $priceType = (string) $resolvedPrice['price_type'];
            $isMemberPrice = (bool) $resolvedPrice['is_member_price'];

            $this->validateServerId(
                product: $product,
                payload: $payload,
            );

            $customerEmail = Str::lower(
                trim((string) $payload['customer_email'])
            );

            $isWalletPayment = $this->isWalletPayment($payload);

            if ($isWalletPayment) {
                $this->validateWalletCustomer($user);
            }

            $paymentMethod = $isWalletPayment
                ? null
                : $this->resolvePaymentMethod(
                    (int) $payload['payment_method_id']
                );

            $subtotal = (float) $price->selling_price;

            if ($paymentMethod instanceof PaymentMethod) {
                $this->validatePaymentLimit(
                    paymentMethod: $paymentMethod,
                    subtotal: $subtotal,
                );
            }

            $adminFee = $paymentMethod instanceof PaymentMethod
                ? $paymentMethod->calculateFee($subtotal)
                : 0;

            $voucherEvaluation = $this->voucherService->evaluate(
                voucherCode: $payload['voucher_code'] ?? null,
                user: $user,
                customerEmail: $customerEmail,
                subtotal: $subtotal,
                lockForUpdate: true,
            );

            $voucher = $voucherEvaluation['voucher'];
            $discountAmount = (float) ($voucherEvaluation['discount_amount'] ?? 0);
            $netProductAmount = max($subtotal - $discountAmount, 0);
            $totalPrice = max($netProductAmount + $adminFee, 0);

            if ($totalPrice <= 0) {
                throw ValidationException::withMessages([
                    'voucher_code' =>
                        'Total transaksi setelah diskon harus lebih besar dari Rp0.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | EXPIRED INVOICE FROM SYSTEM SETTINGS
            |--------------------------------------------------------------------------
            |
            | Sebelumnya invoice dibuat hardcode 24 jam:
            |
            | now()->addHours(24)
            |
            | Sekarang mengikuti:
            |
            | Super Admin → System Settings → Checkout
            | transaction_expiry_minutes
            |
            */

            $expiryMinutes = $this->checkoutExpiryMinutes();

            $expiresAt = now()
                ->addMinutes(
                    $expiryMinutes
                );

            $transactionData = $this->buildTransactionData(
                product: $product,
                user: $user,
                voucher: $voucher,
                paymentMethod: $paymentMethod,
                customerEmail: $customerEmail,
                playerId: trim((string) $payload['player_id']),
                serverId: filled($payload['server_id'] ?? null)
                    ? trim((string) $payload['server_id'])
                    : null,
                subtotal: $subtotal,
                adminFee: $adminFee,
                discountAmount: $discountAmount,
                totalPrice: $totalPrice,
                priceType: $priceType,
                isMemberPrice: $isMemberPrice,
                costPrice: (float) $price->cost_price,
                originalPrice: $price->original_price !== null
                    ? (float) $price->original_price
                    : null,
                isWalletPayment: $isWalletPayment,
                expiresAt: $expiresAt,
                expiryMinutes: $expiryMinutes,
            );

            if ($isWalletPayment) {
                $transaction = $this->createWalletTransaction(
                    transactionData: $transactionData,
                    voucher: $voucher,
                    isMemberPrice: $isMemberPrice,
                    voucherEvaluation: $voucherEvaluation,
                    user: $user,
                );

                $transaction = $this->walletCheckoutService->pay(
                    transaction: $transaction,
                    user: $user,
                );

                return $this->loadCheckoutDetail($transaction);
            }

            $transaction = $this->transactionRepository->createWithPayment(
                transactionData: $transactionData,
                paymentData: $this->buildPaymentData(
                    paymentMethod: $paymentMethod,
                    netProductAmount: $netProductAmount,
                    adminFee: $adminFee,
                    totalPrice: $totalPrice,
                    priceType: $priceType,
                    isMemberPrice: $isMemberPrice,
                    subtotal: $subtotal,
                    discountAmount: $discountAmount,
                    voucher: $voucher,
                    expiresAt: $expiresAt,
                    expiryMinutes: $expiryMinutes,
                ),
                logData: $this->buildTransactionCreatedLog(
                    voucher: $voucher,
                    isMemberPrice: $isMemberPrice,
                    paymentMethodCode: $paymentMethod->code,
                    paymentStatus: Payment::STATUS_PENDING,
                    expiryMinutes: $expiryMinutes,
                ),
            );

            $this->voucherService->recordRedemption(
                evaluation: $voucherEvaluation,
                transaction: $transaction,
                user: $user,
            );

            return $this->loadCheckoutDetail($transaction);
        });
    }

    public function findGuestTransaction(
        string $invoiceCode,
        string $guestToken
    ): ?Transaction {
        return $this->transactionRepository->findByInvoiceAndGuestToken(
            invoiceCode: $invoiceCode,
            guestToken: $guestToken,
        );
    }

    public function findPublicTransaction(
        string $invoiceCode,
        string $customerEmail
    ): ?Transaction {
        return $this->transactionRepository->findByInvoiceAndEmail(
            invoiceCode: $invoiceCode,
            customerEmail: $customerEmail,
        );
    }

    /**
     * @throws ValidationException
     */
    private function resolveProduct(int $productId): Product
    {
        $product = Product::query()
            ->with(['game.category'])
            ->whereKey($productId)
            ->where('is_active', true)
            ->first();

        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Produk tidak ditemukan atau sedang tidak aktif.',
            ]);
        }

        if (! $product->game || ! $product->game->is_active) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Game untuk produk ini sedang tidak aktif.',
            ]);
        }

        if (! $product->game->category || ! $product->game->category->is_active) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Kategori game sedang tidak aktif.',
            ]);
        }

        return $product;
    }

    /**
     * Mengambil payment method aktif dan memastikan channel Snap spesifik
     * benar-benar didukung sebelum invoice lokal dibuat.
     *
     * @throws ValidationException
     */
    private function resolvePaymentMethod(int $paymentMethodId): PaymentMethod
    {
        $paymentMethod = PaymentMethod::query()
            ->active()
            ->whereKey($paymentMethodId)
            ->first();

        if (! $paymentMethod) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Metode pembayaran tidak ditemukan atau sedang tidak aktif.',
            ]);
        }

        if (! $paymentMethod->isMidtrans()) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Metode pembayaran '
                    .$paymentMethod->name
                    .' belum tersedia untuk checkout otomatis.',
            ]);
        }

        $providerCode = MidtransSnapChannel::normalize(
            $paymentMethod->provider_code
        );

        if (MidtransSnapChannel::isGeneric($providerCode)) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Provider code '
                    .$providerCode
                    .' masih terlalu umum. Gunakan channel Midtrans yang spesifik.',
            ]);
        }

        if (! MidtransSnapChannel::supports($providerCode)) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Metode pembayaran '
                    .$paymentMethod->name
                    .' belum didukung oleh konfigurasi Snap Midtrans.',
            ]);
        }

        return $paymentMethod;
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function isWalletPayment(array $payload): bool
    {
        return Str::lower(
            trim((string) ($payload['payment_method_code'] ?? ''))
        ) === Transaction::PAYMENT_METHOD_WALLET;
    }

    /**
     * @throws ValidationException
     */
    private function validateWalletCustomer(?User $user): void
    {
        if (! $user) {
            throw ValidationException::withMessages([
                'payment_method_code' =>
                    'Saldo wallet hanya dapat digunakan setelah login.',
            ]);
        }

        if ($user->hasRole('super_admin')) {
            throw ValidationException::withMessages([
                'payment_method_code' =>
                    'Pembayaran wallet tidak tersedia dalam mode preview super admin.',
            ]);
        }

        if (method_exists($user, 'isActive') && ! $user->isActive()) {
            throw ValidationException::withMessages([
                'payment_method_code' =>
                    'Akun Anda sedang tidak aktif. Hubungi customer support.',
            ]);
        }
    }

    /**
     * @param array<string, mixed> $transactionData
     * @param array<string, mixed> $voucherEvaluation
     */
    private function createWalletTransaction(
        array $transactionData,
        ?Voucher $voucher,
        bool $isMemberPrice,
        array $voucherEvaluation,
        User $user
    ): Transaction {
        $transaction = Transaction::query()->create($transactionData);

        $transaction->logs()->create(
            $this->buildTransactionCreatedLog(
                voucher: $voucher,
                isMemberPrice: $isMemberPrice,
                paymentMethodCode: Transaction::PAYMENT_METHOD_WALLET,
                paymentStatus: Transaction::STATUS_PENDING,
                expiryMinutes: (int) (
                    $transactionData['metadata_json']['checkout']['expiry_minutes']
                    ??
                    $this->checkoutExpiryMinutes()
                ),
            )
        );

        $this->voucherService->recordRedemption(
            evaluation: $voucherEvaluation,
            transaction: $transaction,
            user: $user,
        );

        return $transaction;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildTransactionData(
        Product $product,
        ?User $user,
        ?Voucher $voucher,
        ?PaymentMethod $paymentMethod,
        string $customerEmail,
        string $playerId,
        ?string $serverId,
        float $subtotal,
        float $adminFee,
        float $discountAmount,
        float $totalPrice,
        string $priceType,
        bool $isMemberPrice,
        float $costPrice,
        ?float $originalPrice,
        bool $isWalletPayment,
        mixed $expiresAt,
        int $expiryMinutes
    ): array {
        $paymentMethodSnapshot = $isWalletPayment
            ? [
                'id' => null,
                'code' => Transaction::PAYMENT_METHOD_WALLET,
                'name' => 'Saldo Wallet',
                'provider' => 'internal',
                'provider_code' => Transaction::PAYMENT_METHOD_WALLET,
                'fee_type' => 'fixed',
                'fee_amount' => 0,
            ]
            : [
                'id' => $paymentMethod?->id,
                'code' => $paymentMethod?->code,
                'name' => $paymentMethod?->name,
                'provider' => $paymentMethod?->provider,
                'provider_code' => $paymentMethod?->provider_code,
                'fee_type' => $paymentMethod?->fee_type,
                'fee_amount' => (float) ($paymentMethod?->fee_amount ?? 0),
            ];

        return [
            'invoice_code' => $this->generateInvoiceCode(),
            'guest_token' => Str::random(64),
            'user_id' => $user?->id,
            'game_id' => $product->game_id,
            'product_id' => $product->id,
            'payment_method_id' => $paymentMethod?->id,
            'wallet_transaction_id' => null,
            'voucher_id' => $voucher?->id,
            'voucher_code' => $voucher?->code,
            'player_id' => $playerId,
            'server_id' => $serverId,
            'customer_email' => $customerEmail,
            'subtotal' => $subtotal,
            'admin_fee' => $adminFee,
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
            'status' => Transaction::STATUS_PENDING,
            'payment_method_code' => $isWalletPayment
                ? Transaction::PAYMENT_METHOD_WALLET
                : $paymentMethod?->code,
            'payment_url' => null,
            'metadata_json' => [
                'customer' => [
                    'user_id' => $user?->id,
                    'membership_status' => $user?->membership_status ?? 'guest',
                    'is_member_price' => $isMemberPrice,
                ],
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
                    'price_type' => $priceType,
                    'is_member_price' => $isMemberPrice,
                    'cost_price' => $costPrice,
                    'selling_price' => $subtotal,
                    'original_price' => $originalPrice,
                ],
                'payment_method' => $paymentMethodSnapshot,
                'voucher' => $this->voucherSnapshot(
                    voucher: $voucher,
                    discountAmount: $discountAmount,
                ),
                'checkout' => [
                    'expiry_minutes' => $expiryMinutes,
                    'expires_at' => method_exists($expiresAt, 'toIso8601String')
                        ? $expiresAt->toIso8601String()
                        : (string) $expiresAt,
                ],
            ],
            'expires_at' => $expiresAt,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPaymentData(
        PaymentMethod $paymentMethod,
        float $netProductAmount,
        float $adminFee,
        float $totalPrice,
        string $priceType,
        bool $isMemberPrice,
        float $subtotal,
        float $discountAmount,
        ?Voucher $voucher,
        mixed $expiresAt,
        int $expiryMinutes
    ): array {
        return [
            'payment_method_id' => $paymentMethod->id,
            'provider' => $paymentMethod->provider,
            'provider_reference' => null,
            'provider_transaction_id' => null,
            'status' => Payment::STATUS_PENDING,
            'amount' => $netProductAmount,
            'fee_amount' => $adminFee,
            'total_amount' => $totalPrice,
            'payment_url' => null,
            'metadata_json' => [
                'payment_method_code' => $paymentMethod->code,
                'provider_code' => $paymentMethod->provider_code,
                'price_type' => $priceType,
                'is_member_price' => $isMemberPrice,
                'subtotal_before_discount' => $subtotal,
                'discount_amount' => $discountAmount,
                'voucher_code' => $voucher?->code,
                'checkout' => [
                    'expiry_minutes' => $expiryMinutes,
                    'expires_at' => method_exists($expiresAt, 'toIso8601String')
                        ? $expiresAt->toIso8601String()
                        : (string) $expiresAt,
                ],
            ],
            'expired_at' => $expiresAt,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildTransactionCreatedLog(
        ?Voucher $voucher,
        bool $isMemberPrice,
        string $paymentMethodCode,
        string $paymentStatus,
        int $expiryMinutes
    ): array {
        return [
            'event' => 'transaction_created',
            'from_status' => null,
            'to_status' => Transaction::STATUS_PENDING,
            'message' => $this->transactionCreatedMessage(
                voucher: $voucher,
                isMemberPrice: $isMemberPrice,
                isWalletPayment: $paymentMethodCode === Transaction::PAYMENT_METHOD_WALLET,
                expiryMinutes: $expiryMinutes,
            ),
            'context_json' => [
                'payment_status' => $paymentStatus,
                'payment_method_code' => $paymentMethodCode,
                'is_member_price' => $isMemberPrice,
                'voucher_code' => $voucher?->code,
                'expiry_minutes' => $expiryMinutes,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @throws ValidationException
     */
    private function validateServerId(Product $product, array $payload): void
    {
        if ($product->game->requires_server && blank($payload['server_id'] ?? null)) {
            throw ValidationException::withMessages([
                'server_id' =>
                    'Server ID, Zone ID, atau tagline wajib diisi untuk game ini.',
            ]);
        }
    }

    /**
     * @throws ValidationException
     */
    private function validatePaymentLimit(
        PaymentMethod $paymentMethod,
        float $subtotal
    ): void {
        if (
            $paymentMethod->min_amount !== null
            && $subtotal < (float) $paymentMethod->min_amount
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
            && $subtotal > (float) $paymentMethod->max_amount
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
     * @return array<string, mixed>|null
     */
    private function voucherSnapshot(?Voucher $voucher, float $discountAmount): ?array
    {
        if (! $voucher) {
            return null;
        }

        return [
            'id' => $voucher->id,
            'code' => $voucher->code,
            'name' => $voucher->name,
            'audience' => $voucher->audience,
            'discount_type' => $voucher->discount_type,
            'discount_value' => (float) $voucher->discount_value,
            'max_discount' => $voucher->max_discount !== null
                ? (float) $voucher->max_discount
                : null,
            'discount_amount' => $discountAmount,
        ];
    }

    private function transactionCreatedMessage(
        ?Voucher $voucher,
        bool $isMemberPrice,
        bool $isWalletPayment,
        int $expiryMinutes
    ): string {
        $priceMessage = $isMemberPrice
            ? ' menggunakan harga khusus member'
            : '';

        $voucherMessage = $voucher instanceof Voucher
            ? ' dan voucher '.$voucher->code
            : '';

        $paymentMessage = $isWalletPayment
            ? ' Pembayaran diproses menggunakan saldo wallet.'
            : ' Invoice sedang menunggu pembayaran melalui metode yang dipilih.';

        return 'Invoice berhasil dibuat'
            .$priceMessage
            .$voucherMessage
            .'.'
            .$paymentMessage
            .' Batas pembayaran '
            .$expiryMinutes
            .' menit.';
    }

    private function loadCheckoutDetail(Transaction $transaction): Transaction
    {
        return $transaction->fresh([
            'game.category',
            'product',
            'paymentMethod',
            'payment',
            'walletTransaction',
            'voucher',
            'voucherRedemption',
            'logs',
        ]);
    }

    /**
     * Mengambil batas expired invoice dari System Settings.
     *
     * Default fallback: 60 menit.
     * Batas aman: minimal 5 menit, maksimal 1440 menit.
     */
    private function checkoutExpiryMinutes(): int
    {
        try {
            if (
                ! Schema::hasTable(
                    'system_settings'
                )
            ) {
                return 60;
            }

            /** @var SystemSettingManager $settings */
            $settings =
                app(
                    SystemSettingManager::class
                );

            $checkout =
                $settings->checkout();

            $minutes =
                (int) (
                    $checkout[
                        'transaction_expiry_minutes'
                    ]
                    ??
                    60
                );

            return max(
                5,
                min(
                    $minutes,
                    1440
                )
            );
        } catch (Throwable) {
            return 60;
        }
    }

    private function generateInvoiceCode(): string
    {
        do {
            $invoiceCode = 'INV-'
                .now()->format('Ymd')
                .'-'
                .Str::upper(Str::random(8));
        } while (
            Transaction::query()
                ->where('invoice_code', $invoiceCode)
                ->exists()
        );

        return $invoiceCode;
    }
}
