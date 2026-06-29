@extends('layouts.public')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | GAME DETAIL CHECKOUT SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    */

    $checkoutSettings =
        $checkoutSettings
        ??
        [];

    $contactSettings =
        $contactSettings
        ??
        [];

    /**
     * Email customer login otomatis digunakan sebagai nilai awal.
     *
     * Guest tetap dapat mengisi email secara manual.
     */
    $defaultCustomerEmail =
        auth()
            ->user()
            ?->email
        ??
        '';

    $isAuthenticated =
        auth()
            ->check();

    $guestCheckoutEnabled =
        (bool) (
            $checkoutSettings['guest_checkout_enabled']
            ??
            true
        );

    $userCheckoutEnabled =
        (bool) (
            $checkoutSettings['user_checkout_enabled']
            ??
            true
        );

    $walletPaymentEnabled =
        (bool) (
            $checkoutSettings['wallet_payment_enabled']
            ??
            true
        );

    $voucherEnabled =
        (bool) (
            $checkoutSettings['voucher_enabled']
            ??
            true
        );

    $checkoutNote =
        trim(
            (string) (
                $checkoutSettings['checkout_note']
                ??
                'Pastikan data akun game sudah benar sebelum melakukan pembayaran.'
            )
        );

    $transactionExpiryMinutes =
        (int) (
            $checkoutSettings['transaction_expiry_minutes']
            ??
            60
        );

    $checkoutAllowed =
        $isAuthenticated
            ? $userCheckoutEnabled
            : $guestCheckoutEnabled;

    $checkoutDisabledMessage =
        $isAuthenticated
            ? 'User checkout sedang dinonaktifkan oleh administrator.'
            : 'Guest checkout sedang dinonaktifkan. Silakan login atau hubungi support.';

    $supportWhatsapp =
        trim(
            (string) (
                $contactSettings['whatsapp']
                ??
                ''
            )
        );

    $supportWhatsappUrl =
        trim(
            (string) (
                $contactSettings['whatsapp_url']
                ??
                '#'
            )
        );

    $supportEmail =
        trim(
            (string) (
                $contactSettings['email']
                ??
                ''
            )
        );

    /**
     * URL backend.
     */
    $checkoutStoreUrl =
        route(
            'checkout.store'
        );

    $voucherPreviewUrl =
        route(
            'voucher.preview'
        );

    /**
     * CSRF token dikirim bersama request fetch JSON.
     */
    $csrfToken =
        csrf_token();
@endphp

<section
    x-data="{
        /*
        |--------------------------------------------------------------------------
        | SERVER DATA
        |--------------------------------------------------------------------------
        */

        products:
            @js($products),

        payments:
            @js($payments),

        wallet:
            @js($wallet),

        checkoutStoreUrl:
            @js($checkoutStoreUrl),

        voucherPreviewUrl:
            @js($voucherPreviewUrl),

        csrfToken:
            @js($csrfToken),

        checkoutAllowed:
            @js($checkoutAllowed),

        checkoutDisabledMessage:
            @js($checkoutDisabledMessage),

        walletPaymentEnabled:
            @js($walletPaymentEnabled),

        voucherEnabled:
            @js($voucherEnabled),

        checkoutNote:
            @js($checkoutNote),

        transactionExpiryMinutes:
            @js($transactionExpiryMinutes),

        requiresServer:
            @js((bool) $game['requiresServer']),

        serverLabel:
            @js($game['serverLabel'] ?? 'Server ID'),

        /*
        |--------------------------------------------------------------------------
        | FORM STATE
        |--------------------------------------------------------------------------
        */

        selectedProductId:
            null,

        selectedPaymentType:
            null,

        selectedPaymentId:
            null,

        playerId:
            '',

        serverId:
            '',

        customerEmail:
            @js($defaultCustomerEmail),

        voucherCode:
            '',

        /*
        |--------------------------------------------------------------------------
        | VOUCHER STATE
        |--------------------------------------------------------------------------
        */

        voucherApplied:
            false,

        voucherLoading:
            false,

        voucherData:
            null,

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT STATE
        |--------------------------------------------------------------------------
        */

        confirmationOpen:
            false,

        checkoutLoading:
            false,

        paymentFallbackUrl:
            null,

        /*
        |--------------------------------------------------------------------------
        | FORMAT HELPERS
        |--------------------------------------------------------------------------
        */

        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style:
                        'currency',

                    currency:
                        'IDR',

                    minimumFractionDigits:
                        0,

                    maximumFractionDigits:
                        0
                }
            )
                .format(
                    Number(
                        value
                        ??
                        0
                    )
                );
        },

        /*
        |--------------------------------------------------------------------------
        | PRODUCT HELPERS
        |--------------------------------------------------------------------------
        */

        selectedProduct() {
            return this.products.find(
                (product) =>
                    Number(
                        product.id
                    )
                    ===
                    Number(
                        this.selectedProductId
                    )
            )
            ??
            null;
        },

        selectProduct(productId) {
            this.selectedProductId =
                Number(
                    productId
                );

            /**
             * Voucher harus dihitung ulang jika produk berubah.
             */
            this.resetVoucher();
        },

        productPrice() {
            return Number(
                this.selectedProduct()
                    ?.price
                ??
                0
            );
        },

        /*
        |--------------------------------------------------------------------------
        | PAYMENT HELPERS
        |--------------------------------------------------------------------------
        */

        selectWallet() {
            if (! this.walletPaymentEnabled) {
                this.showMessage(
                    'warning',
                    'Wallet Payment Dinonaktifkan',
                    'Pembayaran menggunakan wallet sedang dinonaktifkan oleh administrator.'
                );

                return;
            }

            if (! this.wallet.canUse) {
                this.showMessage(
                    'warning',
                    'Wallet Belum Dapat Digunakan',
                    this.wallet.message
                );

                return;
            }

            this.selectedPaymentType =
                'wallet';

            this.selectedPaymentId =
                null;
        },

        selectExternalPayment(paymentId) {
            this.selectedPaymentType =
                'external';

            this.selectedPaymentId =
                Number(
                    paymentId
                );
        },

        selectedExternalPayment() {
            if (
                this.selectedPaymentType
                !==
                'external'
            ) {
                return null;
            }

            return this.payments.find(
                (payment) =>
                    Number(
                        payment.id
                    )
                    ===
                    Number(
                        this.selectedPaymentId
                    )
            )
            ??
            null;
        },

        selectedPaymentLabel() {
            if (
                this.selectedPaymentType
                ===
                'wallet'
            ) {
                return 'Saldo Wallet';
            }

            return this.selectedExternalPayment()
                ?.name
                ??
                'Belum dipilih';
        },

        paymentFee() {
            /**
             * Pembayaran wallet tidak memiliki biaya admin.
             */
            if (
                this.selectedPaymentType
                ===
                'wallet'
            ) {
                return 0;
            }

            const payment =
                this.selectedExternalPayment();

            if (! payment) {
                return 0;
            }

            const feeType =
                String(
                    payment.feeType
                    ??
                    ''
                )
                    .toLowerCase();

            const feeAmount =
                Number(
                    payment.feeAmount
                    ??
                    0
                );

            if (
                feeType
                ===
                'percentage'
                ||
                feeType
                ===
                'percent'
            ) {
                return Math.round(
                    this.productPrice()
                    *
                    (
                        feeAmount
                        /
                        100
                    )
                );
            }

            return feeAmount;
        },

        /*
        |--------------------------------------------------------------------------
        | VOUCHER HELPERS
        |--------------------------------------------------------------------------
        */

        resetVoucher() {
            this.voucherApplied =
                false;

            this.voucherData =
                null;
        },

        discountAmount() {
            if (! this.voucherApplied) {
                return 0;
            }

            return Number(
                this.voucherData
                    ?.discount_amount
                ??
                0
            );
        },

        async applyVoucher() {
            if (! this.voucherEnabled) {
                this.resetVoucher();

                this.showMessage(
                    'warning',
                    'Voucher Dinonaktifkan',
                    'Fitur voucher sedang dinonaktifkan oleh administrator.'
                );

                return;
            }

            const normalizedVoucherCode =
                String(
                    this.voucherCode
                    ??
                    ''
                )
                    .trim()
                    .toUpperCase();

            if (
                normalizedVoucherCode
                ===
                ''
            ) {
                this.resetVoucher();

                this.showMessage(
                    'warning',
                    'Voucher Belum Diisi',
                    'Masukkan kode voucher terlebih dahulu.'
                );

                return;
            }

            if (! this.selectedProduct()) {
                this.showMessage(
                    'warning',
                    'Produk Belum Dipilih',
                    'Pilih nominal top up sebelum menggunakan voucher.'
                );

                return;
            }

            if (
                String(
                    this.customerEmail
                    ??
                    ''
                )
                    .trim()
                ===
                ''
            ) {
                this.showMessage(
                    'warning',
                    'Email Belum Diisi',
                    'Masukkan email invoice sebelum menggunakan voucher.'
                );

                return;
            }

            this.voucherLoading =
                true;

            try {
                const response =
                    await fetch(
                        this.voucherPreviewUrl,
                        {
                            method:
                                'POST',

                            headers: {
                                'Accept':
                                    'application/json',

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    this.csrfToken
                            },

                            body:
                                JSON.stringify({
                                    product_id:
                                        this.selectedProduct()
                                            .id,

                                    voucher_code:
                                        normalizedVoucherCode,

                                    customer_email:
                                        String(
                                            this.customerEmail
                                        )
                                            .trim()
                                })
                        }
                    );

                const result =
                    await response.json();

                if (! response.ok) {
                    throw new Error(
                        this.firstErrorMessage(
                            result
                        )
                    );
                }

                this.voucherCode =
                    normalizedVoucherCode;

                this.voucherApplied =
                    true;

                this.voucherData =
                    result.data;

                this.showMessage(
                    'success',
                    'Voucher Berhasil Digunakan',
                    `Diskon ${this.formatRupiah(
                        this.discountAmount()
                    )} berhasil diterapkan.`
                );
            } catch (
                error
            ) {
                this.resetVoucher();

                this.showMessage(
                    'error',
                    'Voucher Tidak Dapat Digunakan',
                    error.message
                    ??
                    'Voucher belum dapat digunakan.'
                );
            } finally {
                this.voucherLoading =
                    false;
            }
        },

        /*
        |--------------------------------------------------------------------------
        | TOTAL CALCULATION
        |--------------------------------------------------------------------------
        */

        totalPayment() {
            return Math.max(
                this.productPrice()
                -
                this.discountAmount()
                +
                this.paymentFee(),
                0
            );
        },

        walletBalanceAfterPayment() {
            return Math.max(
                Number(
                    this.wallet.balance
                    ??
                    0
                )
                -
                this.totalPayment(),
                0
            );
        },

        isWalletBalanceEnough() {
            if (
                this.selectedPaymentType
                !==
                'wallet'
            ) {
                return true;
            }

            return Number(
                this.wallet.balance
                ??
                0
            )
            >=
            this.totalPayment();
        },

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT VALIDATION
        |--------------------------------------------------------------------------
        */

        openConfirmation() {
            if (! this.checkoutAllowed) {
                this.showMessage(
                    'warning',
                    'Checkout Dinonaktifkan',
                    this.checkoutDisabledMessage
                );

                return;
            }

            if (
                String(
                    this.playerId
                    ??
                    ''
                )
                    .trim()
                ===
                ''
            ) {
                this.showMessage(
                    'warning',
                    'Data Akun Belum Lengkap',
                    'Masukkan ID akun game terlebih dahulu.'
                );

                return;
            }

            if (
                this.requiresServer
                &&
                String(
                    this.serverId
                    ??
                    ''
                )
                    .trim()
                ===
                ''
            ) {
                this.showMessage(
                    'warning',
                    'Data Server Belum Lengkap',
                    `Masukkan ${this.serverLabel} terlebih dahulu.`
                );

                return;
            }

            if (! this.selectedProduct()) {
                this.showMessage(
                    'warning',
                    'Produk Belum Dipilih',
                    'Pilih nominal top up terlebih dahulu.'
                );

                return;
            }

            if (! this.selectedPaymentType) {
                this.showMessage(
                    'warning',
                    'Metode Pembayaran Belum Dipilih',
                    'Pilih saldo wallet atau payment gateway terlebih dahulu.'
                );

                return;
            }

            if (
                this.selectedPaymentType
                ===
                'external'
                &&
                ! this.selectedExternalPayment()
            ) {
                this.showMessage(
                    'warning',
                    'Metode Pembayaran Tidak Valid',
                    'Pilih kembali metode pembayaran eksternal.'
                );

                return;
            }

            if (
                String(
                    this.customerEmail
                    ??
                    ''
                )
                    .trim()
                ===
                ''
            ) {
                this.showMessage(
                    'warning',
                    'Email Belum Diisi',
                    'Masukkan email untuk menerima invoice.'
                );

                return;
            }

            if (
                this.selectedPaymentType
                ===
                'wallet'
                &&
                ! this.walletPaymentEnabled
            ) {
                this.showMessage(
                    'warning',
                    'Wallet Payment Dinonaktifkan',
                    'Silakan pilih payment gateway yang tersedia.'
                );

                return;
            }

            if (
                this.selectedPaymentType
                ===
                'wallet'
                &&
                ! this.wallet.canUse
            ) {
                this.showMessage(
                    'warning',
                    'Wallet Belum Dapat Digunakan',
                    this.wallet.message
                );

                return;
            }

            if (
                this.selectedPaymentType
                ===
                'wallet'
                &&
                ! this.isWalletBalanceEnough()
            ) {
                this.showMessage(
                    'warning',
                    'Saldo Wallet Tidak Cukup',
                    `Saldo tersedia ${this.formatRupiah(
                        this.wallet.balance
                    )}. Silakan deposit saldo terlebih dahulu.`
                );

                return;
            }

            this.confirmationOpen =
                true;
        },

        closeConfirmation() {
            if (
                this.checkoutLoading
            ) {
                return;
            }

            this.confirmationOpen =
                false;
        },

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT SUBMISSION
        |--------------------------------------------------------------------------
        */

        async submitCheckout() {
            if (
                this.checkoutLoading
            ) {
                return;
            }

            if (! this.checkoutAllowed) {
                this.showMessage(
                    'warning',
                    'Checkout Dinonaktifkan',
                    this.checkoutDisabledMessage
                );

                return;
            }

            this.checkoutLoading =
                true;

            try {
                const response =
                    await fetch(
                        this.checkoutStoreUrl,
                        {
                            method:
                                'POST',

                            headers: {
                                'Accept':
                                    'application/json',

                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    this.csrfToken
                            },

                            body:
                                JSON.stringify({
                                    product_id:
                                        this.selectedProduct()
                                            ?.id
                                        ??
                                        null,

                                    payment_method_id:
                                        this.selectedPaymentType
                                        ===
                                        'external'
                                            ? this.selectedExternalPayment()
                                                ?.id
                                            : null,

                                    payment_method_code:
                                        this.selectedPaymentType
                                        ===
                                        'wallet'
                                            ? 'wallet'
                                            : null,

                                    player_id:
                                        String(
                                            this.playerId
                                            ??
                                            ''
                                        )
                                            .trim(),

                                    server_id:
                                        String(
                                            this.serverId
                                            ??
                                            ''
                                        )
                                            .trim()
                                        ||
                                        null,

                                    customer_email:
                                        String(
                                            this.customerEmail
                                            ??
                                            ''
                                        )
                                            .trim(),

                                    voucher_code:
                                        this.voucherEnabled
                                            ? (
                                                String(
                                                    this.voucherCode
                                                    ??
                                                    ''
                                                )
                                                    .trim()
                                                ||
                                                null
                                            )
                                            : null
                                })
                        }
                    );

                const result =
                    await response.json();

                if (! response.ok) {
                    throw new Error(
                        this.firstErrorMessage(
                            result
                        )
                    );
                }

                const checkout =
                    result.data
                    ??
                    {};

                this.confirmationOpen =
                    false;

                /*
                |--------------------------------------------------------------------------
                | WALLET PAYMENT
                |--------------------------------------------------------------------------
                |
                | Wallet langsung redirect ke halaman status karena saldo
                | sudah dipotong oleh backend.
                |
                */

                if (
                    checkout.is_wallet_payment
                ) {
                    this.showMessage(
                        'success',
                        'Pembayaran Wallet Berhasil',
                        result.message
                        ??
                        'Saldo wallet berhasil dipotong.'
                    );

                    this.redirectAfterDelay(
                        checkout.redirect_url
                    );

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | MIDTRANS PAYMENT
                |--------------------------------------------------------------------------
                */

                this.openMidtransPayment(
                    checkout
                );
            } catch (
                error
            ) {
                this.showMessage(
                    'error',
                    'Checkout Belum Berhasil',
                    error.message
                    ??
                    'Checkout belum dapat diproses.'
                );
            } finally {
                this.checkoutLoading =
                    false;
            }
        },

        /*
        |--------------------------------------------------------------------------
        | MIDTRANS POPUP AND FALLBACK
        |--------------------------------------------------------------------------
        */

        openMidtransPayment(checkout) {
            this.paymentFallbackUrl =
                checkout.payment_url
                ??
                null;

            /**
             * Gunakan popup jika Snap JS sudah dimuat.
             *
             * Jika Snap JS belum tersedia, payment URL fallback dipakai
             * agar checkout tetap dapat dilanjutkan.
             */
            if (
                checkout.snap_token
                &&
                window.snap
                &&
                typeof window.snap.pay
                ===
                'function'
            ) {
                window.snap.pay(
                    checkout.snap_token,
                    {
                        onSuccess:
                            () => {
                                this.redirectAfterDelay(
                                    checkout.redirect_url,
                                    300
                                );
                            },

                        onPending:
                            () => {
                                this.redirectAfterDelay(
                                    checkout.redirect_url,
                                    300
                                );
                            },

                        onError:
                            () => {
                                this.showMessage(
                                    'error',
                                    'Pembayaran Midtrans Gagal',
                                    'Pembayaran belum berhasil. Silakan coba kembali atau gunakan metode pembayaran lain.'
                                );
                            },

                        onClose:
                            () => {
                                this.showMessage(
                                    'info',
                                    'Popup Pembayaran Ditutup',
                                    'Invoice tetap tersimpan. Anda dapat melanjutkan pembayaran melalui halaman status transaksi.'
                                );

                                this.redirectAfterDelay(
                                    checkout.redirect_url,
                                    900
                                );
                            }
                    }
                );

                return;
            }

            /**
             * Fallback digunakan jika popup belum tersedia.
             */
            if (
                checkout.payment_url
            ) {
                this.showMessage(
                    'info',
                    'Membuka Halaman Pembayaran',
                    'Popup Midtrans belum tersedia. Anda akan diarahkan ke halaman pembayaran.'
                );

                this.redirectAfterDelay(
                    checkout.payment_url,
                    900
                );

                return;
            }

            /**
             * Jika URL fallback juga belum tersedia, buka halaman status.
             */
            this.showMessage(
                'info',
                'Invoice Berhasil Dibuat',
                'Buka halaman status untuk melanjutkan pembayaran.'
            );

            this.redirectAfterDelay(
                checkout.redirect_url,
                900
            );
        },

        redirectAfterDelay(
            url,
            delay = 900
        ) {
            if (! url) {
                return;
            }

            setTimeout(
                () => {
                    window.location.href =
                        url;
                },
                delay
            );
        },

        /*
        |--------------------------------------------------------------------------
        | ERROR AND MESSAGE HELPERS
        |--------------------------------------------------------------------------
        */

        firstErrorMessage(payload) {
            const errors =
                payload
                    ?.errors
                ??
                {};

            const firstErrorGroup =
                Object.values(
                    errors
                )[0];

            if (
                Array.isArray(
                    firstErrorGroup
                )
                &&
                firstErrorGroup.length
                >
                0
            ) {
                return firstErrorGroup[0];
            }

            if (
                typeof firstErrorGroup
                ===
                'string'
            ) {
                return firstErrorGroup;
            }

            return payload
                ?.message
                ??
                'Terjadi kesalahan. Silakan coba kembali.';
        },

        showMessage(
            type,
            title,
            message
        ) {
            if (
                window.Swal
                &&
                typeof window.Swal.fire
                ===
                'function'
            ) {
                window.Swal.fire({
                    icon:
                        type,

                    title:
                        title,

                    text:
                        message,

                    confirmButtonText:
                        'Oke',

                    background:
                        '#0f172a',

                    color:
                        '#ffffff',

                    confirmButtonColor:
                        '#7c3aed'
                });

                return;
            }

            if (
                typeof window.showToast
                ===
                'function'
            ) {
                window.showToast(
                    type,
                    `${title}: ${message}`
                );

                return;
            }

            window.alert(
                `${title}\n\n${message}`
            );
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO GAME DETAIL
    ========================================================== --}}
    <section class="relative overflow-hidden">

        <div class="absolute inset-0 bg-linear-to-br {{ $game['gradient'] }}">
        </div>

        <div class="absolute inset-0 bg-black/45">
        </div>

        <div class="absolute -left-20 top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl">
        </div>

        <div class="absolute -right-20 bottom-0 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl">
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">

            <div class="responsive-scroll">

                <div class="flex min-w-max items-center gap-2 text-xs text-white/70 sm:text-sm">

                    <a
                        href="{{ route('home') }}"
                        class="transition hover:text-white">

                        Home

                    </a>

                    <span>
                        /
                    </span>

                    <a
                        href="{{ route('games.index') }}"
                        class="transition hover:text-white">

                        Games

                    </a>

                    <span>
                        /
                    </span>

                    <span class="font-bold text-white">

                        {{ $game['name'] }}

                    </span>

                </div>

            </div>

            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">

                <div class="flex min-w-0 flex-col gap-5 min-[420px]:flex-row min-[420px]:items-center">

                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-[26px] border border-white/20 bg-white/10 text-5xl shadow-2xl backdrop-blur-xl sm:h-28 sm:w-28 sm:rounded-4xl sm:text-6xl">

                        {{ $game['icon'] }}

                    </div>

                    <div class="min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-bold backdrop-blur-xl">

                                {{ $game['category'] }}

                            </span>

                            <span class="rounded-full border border-green-500/20 bg-green-500/15 px-3 py-1.5 text-xs font-bold text-green-300 backdrop-blur-xl">

                                ✅ Online

                            </span>

                        </div>

                        <h1 class="mt-4 wrap-break-word text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                            {{ $game['name'] }}

                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">

                            {{ $game['description'] }}

                        </p>

                        <p class="mt-3 text-xs text-white/60 sm:text-sm">

                            Publisher:
                            {{ $game['publisher'] }}

                        </p>

                    </div>

                </div>

                <a
                    href="{{ route('games.index') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/20 bg-white/10 px-5 py-3.5 text-sm font-bold backdrop-blur-xl transition hover:bg-white/20 lg:w-auto">

                    ← Kembali ke Games

                </a>

            </div>

        </div>

    </section>

    {{-- =========================================================
        CHECKOUT DISABLED ALERT
    ========================================================== --}}
    @if (! $checkoutAllowed)

        <section class="border-b border-rose-400/20 bg-rose-500/10">

            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">

                <div class="flex flex-col gap-4 rounded-3xl border border-rose-400/20 bg-rose-500/10 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-500/10 text-2xl">
                            ⛔
                        </div>

                        <div>

                            <h2 class="font-black text-white">
                                Checkout Sedang Dinonaktifkan
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-rose-100/80">
                                {{ $checkoutDisabledMessage }}
                            </p>

                        </div>

                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">

                        @guest

                            @if (Route::has('login'))

                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-700">
                                    Login
                                </a>

                            @endif

                        @endguest

                        @if ($supportWhatsapp !== '')

                            <a
                                href="{{ $supportWhatsappUrl ?: '#' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                                Hubungi Support
                            </a>

                        @endif

                    </div>

                </div>

            </div>

        </section>

    @endif

    {{-- =========================================================
        CHECKOUT CONTENT
    ========================================================== --}}
    <section class="py-10 sm:py-14 lg:py-16">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-8 lg:px-8 xl:grid-cols-[minmax(0,1fr)_390px]">

            {{-- =====================================================
                LEFT COLUMN
            ====================================================== --}}
            <div class="min-w-0 space-y-6">

                {{-- =================================================
                    STEP 1 — ACCOUNT INFORMATION
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <header class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black">
                                1
                            </div>

                            <div>

                                <h2 class="text-lg font-black sm:text-xl">
                                    Masukkan Data Akun
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    {{ $checkoutNote }}
                                </p>

                            </div>

                        </div>

                    </header>

                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-1 gap-5 {{ $game['requiresServer'] ? 'sm:grid-cols-2' : '' }}">

                            <div>

                                <label
                                    for="player_id"
                                    class="block text-sm font-semibold text-gray-300">

                                    {{ $game['idLabel'] }}

                                    <span class="text-red-400">
                                        *
                                    </span>

                                </label>

                                <input
                                    id="player_id"
                                    x-model="playerId"
                                    type="text"
                                    placeholder="{{ $game['idPlaceholder'] }}"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            </div>

                            @if ($game['requiresServer'])

                                <div>

                                    <label
                                        for="server_id"
                                        class="block text-sm font-semibold text-gray-300">

                                        {{ $game['serverLabel'] }}

                                        <span class="text-red-400">
                                            *
                                        </span>

                                    </label>

                                    <input
                                        id="server_id"
                                        x-model="serverId"
                                        type="text"
                                        placeholder="{{ $game['serverPlaceholder'] }}"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                </div>

                            @endif

                        </div>

                        <article class="mt-5 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                            <p class="text-sm font-black text-cyan-200">
                                ℹ️ Cara Menemukan Data Akun
                            </p>

                            <p class="mt-2 text-sm leading-relaxed text-cyan-100/70">

                                Buka profile pada game {{ $game['name'] }}, lalu salin
                                {{ $game['idLabel'] }}

                                @if ($game['requiresServer'])
                                    dan {{ $game['serverLabel'] }}
                                @endif

                                dengan benar.

                            </p>

                        </article>

                    </div>

                </article>

                {{-- =================================================
                    STEP 2 — PRODUCT SELECTION
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <header class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black">
                                2
                            </div>

                            <div>

                                <h2 class="text-lg font-black sm:text-xl">
                                    Pilih Nominal Top Up
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Harga otomatis menyesuaikan akun regular atau member aktif.
                                </p>

                            </div>

                        </div>

                    </header>

                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">

                            <template
                                x-for="product in products"
                                :key="product.id">

                                <button
                                    type="button"
                                    @click="selectProduct(product.id)"
                                    :class="Number(selectedProductId) === Number(product.id)
                                        ? 'border-violet-500 bg-violet-500/15 ring-4 ring-violet-500/10'
                                        : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                    class="relative min-w-0 rounded-[22px] border p-4 text-left transition">

                                    <span
                                        x-show="product.badge"
                                        x-text="product.badge"
                                        class="absolute right-3 top-3 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[9px] font-black text-yellow-300">
                                    </span>

                                    <div class="text-xl">
                                        <span x-text="product.icon"></span>
                                    </div>

                                    <h3
                                        x-text="product.name"
                                        class="mt-4 wrap-break-word text-sm font-black">
                                    </h3>

                                    <p
                                        x-text="product.description"
                                        class="mt-2 text-xs leading-relaxed text-gray-500">
                                    </p>

                                    <div class="mt-4">

                                        <p
                                            x-show="product.originalPrice"
                                            x-text="formatRupiah(product.originalPrice)"
                                            class="text-xs text-gray-500 line-through">
                                        </p>

                                        <p
                                            x-text="formatRupiah(product.price)"
                                            class="mt-1 text-sm font-black text-violet-300">
                                        </p>

                                        <p
                                            x-show="product.isMemberPrice"
                                            class="mt-2 text-[10px] font-black uppercase tracking-widest text-green-300">

                                            💎 Harga Member

                                        </p>

                                    </div>

                                </button>

                            </template>

                        </div>

                        <div
                            x-show="products.length === 0"
                            class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 text-sm leading-relaxed text-yellow-100/70">

                            Produk belum tersedia untuk game ini.

                        </div>

                    </div>

                </article>

                {{-- =================================================
                    STEP 3 — PAYMENT METHOD
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <header class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black">
                                3
                            </div>

                            <div>

                                <h2 class="text-lg font-black sm:text-xl">
                                    Pilih Metode Pembayaran
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Gunakan saldo wallet atau payment gateway yang tersedia.
                                </p>

                            </div>

                        </div>

                    </header>

                    <div class="space-y-5 p-5 sm:p-6">

                        {{-- =========================================
                            WALLET INTERNAL
                        ========================================== --}}
                        <section>

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                                Saldo Akun
                            </p>

                            @if ($walletPaymentEnabled)

                                <button
                                    type="button"
                                    @click="selectWallet()"
                                    :class="selectedPaymentType === 'wallet'
                                        ? 'border-violet-500 bg-violet-500/15 ring-4 ring-violet-500/10'
                                        : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                    class="mt-3 w-full rounded-3xl border p-4 text-left transition sm:p-5">

                                    <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-center min-[440px]:justify-between">

                                        <div class="flex min-w-0 items-start gap-3">

                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-green-500/20 bg-green-500/10 text-xl">
                                                💰
                                            </div>

                                            <div class="min-w-0">

                                                <div class="flex flex-wrap items-center gap-2">

                                                    <h3 class="font-black text-white">
                                                        Saldo Wallet
                                                    </h3>

                                                    <span
                                                        x-show="wallet.canUse"
                                                        class="rounded-full border border-green-500/20 bg-green-500/10 px-2.5 py-1 text-[10px] font-black text-green-300">

                                                        TANPA BIAYA ADMIN

                                                    </span>

                                                    <span
                                                        x-show="! wallet.canUse"
                                                        class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2.5 py-1 text-[10px] font-black text-yellow-300">

                                                        TIDAK TERSEDIA

                                                    </span>

                                                </div>

                                                <p
                                                    x-text="wallet.message"
                                                    class="mt-2 text-xs leading-relaxed text-gray-500">
                                                </p>

                                            </div>

                                        </div>

                                        <div class="shrink-0 text-left min-[440px]:text-right">

                                            <p class="text-xs text-gray-500">
                                                Saldo Tersedia
                                            </p>

                                            <p
                                                x-text="wallet.balanceLabel"
                                                class="mt-1 text-lg font-black text-green-300">
                                            </p>

                                        </div>

                                    </div>

                                </button>

                                <div
                                    x-show="! wallet.isAuthenticated"
                                    class="mt-3 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                                    <p class="text-xs leading-relaxed text-cyan-100/70">
                                        Login terlebih dahulu untuk menyimpan saldo dan membayar
                                        lebih cepat menggunakan wallet.
                                    </p>

                                    <a
                                        :href="wallet.loginUrl"
                                        class="mt-3 inline-flex rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-2.5 text-xs font-black text-cyan-300 transition hover:bg-cyan-500/20">

                                        Login ke Akun →

                                    </a>

                                </div>

                                <div
                                    x-show="wallet.isAuthenticated && wallet.walletUrl"
                                    class="mt-3">

                                    <a
                                        :href="wallet.walletUrl"
                                        class="text-xs font-black text-violet-300 transition hover:text-violet-200">

                                        ＋ Deposit saldo wallet →

                                    </a>

                                </div>

                            @else

                                <article class="mt-3 rounded-3xl border border-amber-400/20 bg-amber-500/10 p-5">

                                    <div class="flex gap-3">

                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 text-xl">
                                            💳
                                        </div>

                                        <div>

                                            <h3 class="font-black text-amber-200">
                                                Wallet Payment Dinonaktifkan
                                            </h3>

                                            <p class="mt-2 text-xs leading-6 text-amber-100/70">
                                                Pembayaran menggunakan saldo wallet sedang dinonaktifkan.
                                                Silakan gunakan payment gateway yang tersedia.
                                            </p>

                                        </div>

                                    </div>

                                </article>

                            @endif

                        </section>

                        {{-- =========================================
                            EXTERNAL PAYMENTS
                        ========================================== --}}
                        <section>

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                                Payment Gateway
                            </p>

                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">

                                <template
                                    x-for="payment in payments"
                                    :key="payment.id">

                                    <button
                                        type="button"
                                        @click="selectExternalPayment(payment.id)"
                                        :class="selectedPaymentType === 'external'
                                            && Number(selectedPaymentId) === Number(payment.id)
                                                ? 'border-violet-500 bg-violet-500/15 ring-4 ring-violet-500/10'
                                                : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                        class="relative min-w-0 rounded-[22px] border p-4 text-left transition">

                                        <div class="flex items-start gap-3">

                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">

                                                <span x-text="payment.icon"></span>

                                            </div>

                                            <div class="min-w-0 flex-1">

                                                <div class="flex flex-wrap items-center gap-2">

                                                    <h3
                                                        x-text="payment.name"
                                                        class="wrap-break-word text-sm font-black">
                                                    </h3>

                                                    <span
                                                        x-show="payment.badge"
                                                        x-text="payment.badge"
                                                        class="rounded-full border border-green-500/20 bg-green-500/10 px-2.5 py-1 text-[10px] font-bold text-green-400">
                                                    </span>

                                                </div>

                                                <p
                                                    x-text="payment.description"
                                                    class="mt-2 text-xs leading-relaxed text-gray-500">
                                                </p>

                                                <p class="mt-3 text-xs font-bold text-cyan-400">

                                                    Biaya:

                                                    <span
                                                        x-text="paymentFee() === 0
                                                            && Number(selectedPaymentId) === Number(payment.id)
                                                            ? 'Gratis'
                                                            : (
                                                                payment.feeType === 'percentage'
                                                                || payment.feeType === 'percent'
                                                                    ? `${payment.feeAmount}%`
                                                                    : (
                                                                        Number(payment.feeAmount ?? 0) === 0
                                                                            ? 'Gratis'
                                                                            : formatRupiah(payment.feeAmount)
                                                                    )
                                                            )">
                                                    </span>

                                                </p>

                                            </div>

                                        </div>

                                    </button>

                                </template>

                            </div>

                            <div
                                x-show="payments.length === 0"
                                class="mt-3 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4 text-xs leading-relaxed text-yellow-100/70">

                                Payment gateway belum tersedia. Hubungi administrator.

                            </div>

                        </section>

                    </div>

                </article>

                {{-- =================================================
                    STEP 4 — CONTACT AND VOUCHER
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <header class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black">
                                4
                            </div>

                            <div>

                                <h2 class="text-lg font-black sm:text-xl">
                                    Informasi Kontak dan Voucher
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Email digunakan untuk invoice dan pengecekan transaksi.
                                </p>

                            </div>

                        </div>

                    </header>

                    <div class="space-y-5 p-5 sm:p-6">

                        <div>

                            <label
                                for="customer_email"
                                class="block text-sm font-semibold text-gray-300">

                                Email Invoice

                                <span class="text-red-400">
                                    *
                                </span>

                            </label>

                            <input
                                id="customer_email"
                                x-model="customerEmail"
                                type="email"
                                placeholder="email@example.com"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        @if ($voucherEnabled)

                            <div>

                                <label
                                    for="voucher_code"
                                    class="block text-sm font-semibold text-gray-300">

                                    Kode Voucher

                                    <span class="text-xs font-normal text-gray-500">
                                        — opsional
                                    </span>

                                </label>

                                <div class="mt-3 flex flex-col gap-3 min-[440px]:flex-row">

                                    <input
                                        id="voucher_code"
                                        x-model="voucherCode"
                                        @input="resetVoucher()"
                                        type="text"
                                        placeholder="Masukkan kode voucher"
                                        class="min-w-0 flex-1 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:normal-case placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <button
                                        type="button"
                                        @click="applyVoucher()"
                                        :disabled="voucherLoading"
                                        class="rounded-2xl border border-violet-500/30 bg-violet-500/10 px-5 py-4 text-sm font-black text-violet-300 transition hover:bg-violet-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                                        <span x-show="! voucherLoading">
                                            Gunakan Voucher
                                        </span>

                                        <span x-show="voucherLoading">
                                            Memeriksa...
                                        </span>

                                    </button>

                                </div>

                            </div>

                        @else

                            <article class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4">

                                <p class="text-sm font-black text-amber-200">
                                    🎟️ Voucher Dinonaktifkan
                                </p>

                                <p class="mt-2 text-xs leading-6 text-amber-100/70">
                                    Fitur voucher sedang dinonaktifkan oleh administrator.
                                    Kode voucher tidak akan diproses saat checkout.
                                </p>

                            </article>

                        @endif

                        @if ($voucherEnabled)

                        <article
                            x-show="voucherApplied"
                            x-cloak
                            class="rounded-3xl border border-green-500/20 bg-green-500/10 p-4">

                            <p class="text-sm font-black text-green-200">

                                ✅
                                <span x-text="voucherData?.voucher_name ?? voucherCode"></span>

                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-green-100/70">

                                Voucher berhasil digunakan. Potongan:

                                <span
                                    x-text="formatRupiah(discountAmount())"
                                    class="font-black text-green-100">
                                </span>

                            </p>

                        </article>

                        @endif

                    </div>

                </article>

            </div>

            {{-- =====================================================
                RIGHT SUMMARY
            ====================================================== --}}
            <aside class="h-fit rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[32px] sm:p-6 lg:sticky lg:top-24">

                <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                    Order Summary
                </p>

                <h2 class="mt-2 text-xl font-black text-white">
                    Ringkasan Pesanan
                </h2>

                <div class="mt-5 space-y-4">

                    <div class="flex justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Game
                        </span>

                        <span class="text-right font-black text-gray-200">
                            {{ $game['name'] }}
                        </span>

                    </div>

                    <div class="flex justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Produk
                        </span>

                        <span
                            x-text="selectedProduct()?.name ?? 'Belum dipilih'"
                            class="text-right font-black text-gray-200">
                        </span>

                    </div>

                    <div class="flex justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Metode Pembayaran
                        </span>

                        <span
                            x-text="selectedPaymentLabel()"
                            class="text-right font-black text-gray-200">
                        </span>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="space-y-3">

                            <div class="flex justify-between gap-4 text-sm">

                                <span class="text-gray-500">
                                    Harga Produk
                                </span>

                                <span
                                    x-text="formatRupiah(productPrice())"
                                    class="font-black text-gray-200">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4 text-sm">

                                <span class="text-gray-500">
                                    Biaya Admin
                                </span>

                                <span
                                    x-text="paymentFee() === 0
                                        ? 'Gratis'
                                        : formatRupiah(paymentFee())"
                                    class="font-black text-gray-200">
                                </span>

                            </div>

                            <div
                                x-show="voucherApplied"
                                class="flex justify-between gap-4 text-sm">

                                <span class="text-green-400">
                                    Diskon Voucher
                                </span>

                                <span
                                    x-text="`- ${formatRupiah(discountAmount())}`"
                                    class="font-black text-green-300">
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-end justify-between gap-4">

                            <span class="text-sm font-black text-gray-300">
                                Total Pembayaran
                            </span>

                            <span
                                x-text="formatRupiah(totalPayment())"
                                class="text-right text-2xl font-black text-white">
                            </span>

                        </div>

                    </div>

                    <article
                        x-show="selectedPaymentType === 'wallet'"
                        class="rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                        <p class="text-xs text-green-100/60">
                            Saldo Setelah Pembayaran
                        </p>

                        <p
                            x-text="formatRupiah(walletBalanceAfterPayment())"
                            class="mt-2 text-lg font-black text-green-200">
                        </p>

                    </article>

                </div>

                <button
                    type="button"
                    @click="openConfirmation()"
                    :disabled="! checkoutAllowed"
                    :class="checkoutAllowed
                        ? 'bg-violet-600 hover:bg-violet-700'
                        : 'cursor-not-allowed bg-slate-700 text-slate-400'"
                    class="mt-6 flex w-full items-center justify-center rounded-2xl px-5 py-4 text-sm font-black text-white transition">

                    <span x-show="checkoutAllowed">
                        Lanjutkan Pembayaran →
                    </span>

                    <span x-show="! checkoutAllowed">
                        Checkout Dinonaktifkan
                    </span>

                </button>

                <article class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                    <p class="text-xs font-black text-gray-300">
                        🔐 Transaksi Aman
                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                        {{ $checkoutNote }}
                        Total akhir dihitung kembali oleh backend.
                        Invoice akan kedaluwarsa dalam {{ $transactionExpiryMinutes }} menit.
                    </p>

                </article>

            </aside>

        </div>

    </section>

    {{-- =========================================================
        CHECKOUT CONFIRMATION MODAL
    ========================================================== --}}
    <div
        x-show="confirmationOpen"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="closeConfirmation()"
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeConfirmation()"
            class="my-auto w-full max-w-2xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <header class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Checkout Confirmation
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Konfirmasi Pesanan
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeConfirmation()"
                    :disabled="checkoutLoading"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-gray-300 transition hover:bg-white/10 hover:text-white disabled:opacity-50">

                    ✕

                </button>

            </header>

            <div class="space-y-4 p-5 sm:p-7">

                <article class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm font-black text-yellow-200">
                        ⚠️ Periksa data sebelum melanjutkan
                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">
                        Pastikan ID akun game, produk, dan metode pembayaran
                        sudah benar. Kesalahan data tujuan dapat menyebabkan
                        top up gagal dikirim.
                    </p>

                </article>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Akun Game
                        </p>

                        <p
                            x-text="requiresServer
                                ? `${playerId} (${serverId})`
                                : playerId"
                            class="mt-2 break-words text-sm font-black text-white">
                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Produk
                        </p>

                        <p
                            x-text="selectedProduct()?.name ?? '-'"
                            class="mt-2 break-words text-sm font-black text-white">
                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Metode Pembayaran
                        </p>

                        <p
                            x-text="selectedPaymentLabel()"
                            class="mt-2 break-words text-sm font-black text-white">
                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Total Pembayaran
                        </p>

                        <p
                            x-text="formatRupiah(totalPayment())"
                            class="mt-2 break-words text-lg font-black text-green-300">
                        </p>

                    </div>

                </div>

            </div>

            <footer class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    @click="closeConfirmation()"
                    :disabled="checkoutLoading"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-black text-white transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-50">

                    Periksa Kembali

                </button>

                <button
                    type="button"
                    @click="submitCheckout()"
                    :disabled="checkoutLoading"
                    class="flex items-center justify-center gap-2 rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700 disabled:cursor-not-allowed disabled:opacity-50">

                    <span
                        x-show="checkoutLoading"
                        class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white">
                    </span>

                    <span x-show="! checkoutLoading">
                        Konfirmasi dan Bayar
                    </span>

                    <span x-show="checkoutLoading">
                        Memproses...
                    </span>

                </button>

            </footer>

        </section>

    </div>

</section>

@endsection
