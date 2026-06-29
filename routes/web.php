<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsBuilderController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\MembershipOrderController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\MediaManagerController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\SupplierProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\WalletDepositController as AdminWalletDepositController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CustomerTestimonialController as AdminCustomerTestimonialController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Dashboard\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Dashboard\MembershipController;
use App\Http\Controllers\Dashboard\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Dashboard\ProfileController as CustomerProfileController;
use App\Http\Controllers\Dashboard\CustomerTestimonialController as DashboardCustomerTestimonialController;
use App\Http\Controllers\Dashboard\SettingsController as CustomerSettingsController;
use App\Http\Controllers\Dashboard\TransactionController as CustomerTransactionController;
use App\Http\Controllers\Dashboard\VoucherController as CustomerVoucherController;
use App\Http\Controllers\Dashboard\WalletController as CustomerWalletController;
use App\Http\Controllers\Dashboard\WalletDepositController as CustomerWalletDepositController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Frontend\GuestCheckoutController;
use App\Http\Controllers\Frontend\PaymentStatusController;
use App\Http\Controllers\Frontend\PromoController as FrontendPromoController;
use App\Http\Controllers\Frontend\TransactionCheckController;
use App\Http\Controllers\Frontend\VoucherPreviewController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\GameCatalogController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\SuperAdmin\ActivityLogController;
use App\Http\Controllers\SuperAdmin\AdminAccountController;
use App\Http\Controllers\SuperAdmin\ApiIntegrationController;
use App\Http\Controllers\SuperAdmin\BackupMaintenanceController;
use App\Http\Controllers\SuperAdmin\CustomerActivityLogController;
use App\Http\Controllers\SuperAdmin\ManualReviewTransactionController;
use App\Http\Controllers\SuperAdmin\PromoMonitoringController;
use App\Http\Controllers\SuperAdmin\QueueMonitoringController;
use App\Http\Controllers\SuperAdmin\RolePermissionController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SuperAdminTransactionController;
use App\Http\Controllers\SuperAdmin\SuperAdminCustomerController;
use App\Http\Controllers\SuperAdmin\SuperAdminNotificationCenterController;
use App\Http\Controllers\SuperAdmin\SuperAdminNotificationSecurityAlertHistoryController;
use App\Http\Controllers\SuperAdmin\SuperAdminNotificationSecurityAlertController;
use App\Http\Controllers\SuperAdmin\SuperAdminNotificationSecurityReportController;
use App\Http\Controllers\SuperAdmin\SystemHealthController;
use App\Http\Controllers\SuperAdmin\SecurityLogController;
use App\Http\Controllers\SuperAdmin\SystemSettingController;
use App\Http\Controllers\SuperAdmin\TransactionAuditController;
use App\Http\Controllers\SuperAdmin\SuperAdminNotificationActionLogController;
use App\Http\Controllers\Webhooks\MidtransMembershipWebhookController;
use App\Http\Controllers\Webhooks\MidtransNotificationController;
use App\Http\Controllers\Webhooks\MidtransWalletDepositWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC WEBHOOK ROUTES
|--------------------------------------------------------------------------
|
| Route webhook tidak menggunakan auth karena dipanggil langsung
| oleh server Midtrans.
|
*/

/*
|--------------------------------------------------------------------------
| MIDTRANS TOP UP WEBHOOK
|--------------------------------------------------------------------------
*/

Route::post('/payments/midtrans/notification', [
    MidtransNotificationController::class,
    '__invoke',
])
    ->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| MIDTRANS MEMBERSHIP WEBHOOK
|--------------------------------------------------------------------------
*/

Route::post(
    '/webhooks/midtrans/membership',
    MidtransMembershipWebhookController::class
)
    ->name('webhooks.midtrans.membership');

/*
|--------------------------------------------------------------------------
| MIDTRANS WALLET DEPOSIT WEBHOOK
|--------------------------------------------------------------------------
|
| Endpoint ini dipanggil langsung oleh server Midtrans ketika status
| pembayaran deposit wallet berubah.
|
| Route tidak memakai auth karena bukan dipanggil oleh browser user.
| Keamanan diperiksa melalui signature_key Midtrans pada controller.
|
*/

Route::post(
    '/webhooks/midtrans/wallet-deposit',
    MidtransWalletDepositWebhookController::class
)
    ->name('webhooks.midtrans.wallet-deposit');

/*
|--------------------------------------------------------------------------
| PUBLIC FRONTEND ROUTES
|--------------------------------------------------------------------------
|
| Guest tetap dapat membuka homepage, melihat game, checkout,
| memakai voucher, dan mengecek status transaksi tanpa membuat akun.
|
*/

Route::get('/', [
    HomeController::class,
    'index',
])
    ->middleware('maintenance.preview')
    ->name('home');

/*
|--------------------------------------------------------------------------
| GAME CATALOG
|--------------------------------------------------------------------------
*/

Route::get('/games', [
    GameCatalogController::class,
    'index',
])
    ->middleware('maintenance.preview')
    ->name('games.index');

Route::get('/games/{game:slug}', [
    GameCatalogController::class,
    'show',
])
    ->middleware('maintenance.preview')
    ->name('games.show');

/*
|--------------------------------------------------------------------------
| PROMO PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/promo', [
    FrontendPromoController::class,
    'index',
])
    ->middleware('maintenance.preview')
    ->name('promo.index');

/*
|--------------------------------------------------------------------------
| NEWS PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/news', [
    NewsController::class,
    'index',
])
    ->middleware('maintenance.preview')
    ->name('news');

Route::get('/news/{blog:slug}', [
    NewsController::class,
    'show',
])
    ->middleware('maintenance.preview')
    ->name('news.show');

/*
|--------------------------------------------------------------------------
| CHECKOUT PUBLIC
|--------------------------------------------------------------------------
*/

Route::view(
    '/checkout',
    'pages.public.checkout'
)
    ->name('checkout');

Route::post('/checkout/order', [
    GuestCheckoutController::class,
    'store',
])
    ->middleware([
        'maintenance.preview',
        'throttle:10,1',
    ])
    ->name('checkout.store');

/*
|--------------------------------------------------------------------------
| VOUCHER PREVIEW
|--------------------------------------------------------------------------
|
| VoucherPreviewController merupakan invokable controller.
| Karena controller memakai method __invoke(), class dipanggil
| secara langsung tanpa menuliskan nama method.
|
*/

Route::post(
    '/voucher/preview',
    VoucherPreviewController::class
)
    ->middleware([
        'maintenance.preview',
        'throttle:20,1',
    ])
    ->name('voucher.preview');

/*
|--------------------------------------------------------------------------
| PAYMENT STATUS PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/payment-status/{invoice}', [
    PaymentStatusController::class,
    'show',
])
    ->middleware('maintenance.preview')
    ->name('payment.status');

/*
|--------------------------------------------------------------------------
| TRANSACTION CHECKER PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/cek-transaksi', [
    TransactionCheckController::class,
    'index',
])
    ->name('transaction.check');

Route::post('/cek-transaksi', [
    TransactionCheckController::class,
    'search',
])
    ->middleware([
        'maintenance.preview',
        'throttle:20,1',
    ])
    ->name('transaction.search');

/*
|--------------------------------------------------------------------------
| PREVIEW AND UI TEST ROUTES
|--------------------------------------------------------------------------
*/

Route::view(
    '/maintenance-preview',
    'pages.public.maintenance-preview'
)
    ->name('maintenance.preview');

Route::view(
    '/ui-test/states',
    'pages.public.ui-state-test'
)
    ->name('ui.states.test');

Route::view(
    '/ui-test/components',
    'pages.public.ui-component-test'
)
    ->name('ui.components.test');

/*
|--------------------------------------------------------------------------
| GUEST AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'guest',
])
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        Route::get('/login', [
            AuthenticatedSessionController::class,
            'create',
        ])
            ->name('login');

        Route::post('/login', [
            AuthenticatedSessionController::class,
            'store',
        ])
            ->name('login.store');

        /*
        |--------------------------------------------------------------------------
        | REGISTER
        |--------------------------------------------------------------------------
        */

        Route::get('/register', [
            RegisteredUserController::class,
            'create',
        ])
            ->name('register');

        Route::post('/register', [
            RegisteredUserController::class,
            'store',
        ])
            ->name('register.store');

        /*
        |--------------------------------------------------------------------------
        | FORGOT PASSWORD
        |--------------------------------------------------------------------------
        */

        Route::get('/forgot-password', [
            PasswordResetLinkController::class,
            'create',
        ])
            ->name('password.request');

        Route::post('/forgot-password', [
            PasswordResetLinkController::class,
            'store',
        ])
            ->name('password.email');

        /*
        |--------------------------------------------------------------------------
        | RESET PASSWORD
        |--------------------------------------------------------------------------
        */

        Route::get('/reset-password/{token}', [
            NewPasswordController::class,
            'create',
        ])
            ->name('password.reset');

        Route::post('/reset-password', [
            NewPasswordController::class,
            'store',
        ])
            ->name('password.update');

        /*
        |--------------------------------------------------------------------------
        | OTP PREVIEW
        |--------------------------------------------------------------------------
        |
        | Backend OTP dapat ditambahkan pada tahap keamanan lanjutan.
        |
        */

        Route::view(
            '/otp',
            'pages.auth.otp'
        )
            ->name('otp');
    });

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES WITHOUT VERIFIED MIDDLEWARE
|--------------------------------------------------------------------------
|
| Logout dan proses verifikasi email harus tetap dapat digunakan
| meskipun email user belum diverifikasi.
|
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
])
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [
            AuthenticatedSessionController::class,
            'destroy',
        ])
            ->name('logout');

        /*
        |--------------------------------------------------------------------------
        | EMAIL VERIFICATION NOTICE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/email/verify',
            EmailVerificationPromptController::class
        )
            ->name('verification.notice');

        /*
        |--------------------------------------------------------------------------
        | EMAIL VERIFICATION HANDLER
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/email/verify/{id}/{hash}',
            VerifyEmailController::class
        )
            ->middleware([
                'signed',
                'throttle:6,1',
            ])
            ->name('verification.verify');

        /*
        |--------------------------------------------------------------------------
        | RESEND EMAIL VERIFICATION
        |--------------------------------------------------------------------------
        */

        Route::post('/email/verification-notification', [
            EmailVerificationNotificationController::class,
            'store',
        ])
            ->middleware([
                'throttle:6,1',
            ])
            ->name('verification.send');
    });

/*
|--------------------------------------------------------------------------
| VERIFIED PANEL REDIRECT
|--------------------------------------------------------------------------
|
| Setelah login user diarahkan menuju panel sesuai role:
|
| - super_admin → superadmin.dashboard
| - admin       → admin.dashboard
| - user/member → dashboard.index
|
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
])
    ->group(function (): void {
        Route::get(
            '/panel',
            DashboardRedirectController::class
        )
            ->name('panel');
    });

/*
|--------------------------------------------------------------------------
| USER, MEMBER, AND SUPER ADMIN CUSTOMER DASHBOARD ROUTES
|--------------------------------------------------------------------------
|
| User dan member menggunakan dashboard customer.
|
| Super admin juga diperbolehkan membuka dashboard customer
| sebagai mode preview tanpa kehilangan akses superadmin panel.
|
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
    'role:user|member|super_admin',
])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | DASHBOARD OVERVIEW
        |--------------------------------------------------------------------------
        */

        Route::get('/', [
            CustomerDashboardController::class,
            'index',
        ])
            ->name('index');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        Route::get('/transactions', [
            CustomerTransactionController::class,
            'index',
        ])
            ->name('transactions');

        Route::get('/transactions/{transaction}', [
            CustomerTransactionController::class,
            'show',
        ])
            ->whereNumber(
                'transaction'
            )
            ->name('transactions.show');

        Route::post('/transactions/{transaction}/testimonial', [
            DashboardCustomerTestimonialController::class,
            'store',
        ])
            ->whereNumber('transaction')
            ->name('testimonials.store');

        Route::put('/transactions/{transaction}/testimonial', [
            DashboardCustomerTestimonialController::class,
            'update',
        ])
            ->whereNumber('transaction')
            ->name('testimonials.update');

        Route::delete('/transactions/{transaction}/testimonial', [
            DashboardCustomerTestimonialController::class,
            'destroy',
        ])
            ->whereNumber('transaction')
            ->name('testimonials.destroy');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER WALLET
        |--------------------------------------------------------------------------
        */

        Route::get('/wallet', [
            CustomerWalletController::class,
            'index',
        ])
            ->name('wallet');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER WALLET DEPOSITS
        |--------------------------------------------------------------------------
        |
        | Deposit wallet hanya dapat dilakukan oleh customer yang sudah
        | login dan memiliki email terverifikasi.
        |
        | Customer membuat invoice deposit melalui halaman wallet,
        | kemudian menyelesaikan pembayaran menggunakan popup Midtrans.
        |
        */

        Route::post('/wallet/deposits', [
            CustomerWalletDepositController::class,
            'store',
        ])
            ->middleware([
                'throttle:5,1',
            ])
            ->name('wallet.deposits.store');

        Route::get('/wallet/deposits/{walletDeposit}', [
            CustomerWalletDepositController::class,
            'show',
        ])
            ->whereNumber(
                'walletDeposit'
            )
            ->name('wallet.deposits.show');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER VOUCHERS
        |--------------------------------------------------------------------------
        |
        | Voucher guest tidak ditampilkan pada dashboard akun login.
        | Voucher member hanya tampil setelah membership aktif.
        |
        */

        Route::get('/vouchers', [
            CustomerVoucherController::class,
            'index',
        ])
            ->name('vouchers');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER MEMBERSHIP THROUGH MIDTRANS
        |--------------------------------------------------------------------------
        */

        Route::get('/membership', [
            MembershipController::class,
            'index',
        ])
            ->name('membership');

        Route::post('/membership/orders', [
            MembershipController::class,
            'store',
        ])
            ->middleware([
                'throttle:5,1',
            ])
            ->name('membership.orders.store');

        Route::get('/membership/orders/{membershipOrder}', [
            MembershipController::class,
            'showOrder',
        ])
            ->whereNumber(
                'membershipOrder'
            )
            ->name('membership.orders.show');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER NOTIFICATIONS
        |--------------------------------------------------------------------------
        |
        | Route read-all harus ditempatkan sebelum route dinamis
        | /notifications/{notification}/read.
        |
        */

        Route::get('/notifications', [
            CustomerNotificationController::class,
            'index',
        ])
            ->name('notifications');

        Route::patch('/notifications/read-all', [
            CustomerNotificationController::class,
            'markAllAsRead',
        ])
            ->name('notifications.read-all');

        Route::patch('/notifications/{notification}/read', [
            CustomerNotificationController::class,
            'markAsRead',
        ])
            ->name('notifications.read');

        Route::delete('/notifications/{notification}', [
            CustomerNotificationController::class,
            'destroy',
        ])
            ->name('notifications.destroy');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER ACCOUNT SETTINGS
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', [
            CustomerSettingsController::class,
            'show',
        ])
            ->name('settings');

        Route::put('/settings', [
            CustomerSettingsController::class,
            'update',
        ])
            ->name('settings.update');

        Route::delete('/settings/reset', [
            CustomerSettingsController::class,
            'reset',
        ])
            ->name('settings.reset');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER PROFILE
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [
            CustomerProfileController::class,
            'show',
        ])
            ->name('profile');

        Route::patch('/profile', [
            CustomerProfileController::class,
            'updateProfile',
        ])
            ->name('profile.update');

        Route::post('/profile/avatar', [
            CustomerProfileController::class,
            'updateAvatar',
        ])
            ->name('profile.avatar.update');

        Route::delete('/profile/avatar', [
            CustomerProfileController::class,
            'destroyAvatar',
        ])
            ->name('profile.avatar.destroy');

        Route::put('/profile/password', [
            CustomerProfileController::class,
            'updatePassword',
        ])
            ->name('profile.password.update');

        Route::post('/profile/logout-other-devices', [
            CustomerProfileController::class,
            'logoutOtherDevices',
        ])
            ->name('profile.logout-other-devices');
    });

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
    'role:admin|super_admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', AdminDashboardController::class)
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | SUPPLIER PRODUCTS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:supplier-products.view'
        )
            ->group(function (): void {
                Route::get('/supplier-products', [
                    SupplierProductController::class,
                    'index',
                ])
                    ->name('supplier-products.index');

                Route::post('/supplier-products/digiflazz/check-balance', [
                    SupplierProductController::class,
                    'checkDigiflazzBalance',
                ])
                    ->name('supplier-products.digiflazz.check-balance');
            });

        Route::middleware(
            'permission:supplier-products.create'
        )
            ->group(function (): void {
                Route::post('/supplier-products', [
                    SupplierProductController::class,
                    'store',
                ])
                    ->name('supplier-products.store');

                Route::post('/supplier-products/digiflazz/sync', [
                    SupplierProductController::class,
                    'syncDigiflazz',
                ])
                    ->name('supplier-products.digiflazz.sync');
            });

        Route::middleware(
            'permission:supplier-products.update'
        )
            ->group(function (): void {
                Route::put('/supplier-products/{supplierProduct}', [
                    SupplierProductController::class,
                    'update',
                ])
                    ->name('supplier-products.update');
            });

        Route::middleware(
            'permission:supplier-products.delete'
        )
            ->group(function (): void {
                Route::delete('/supplier-products/{supplierProduct}', [
                    SupplierProductController::class,
                    'destroy',
                ])
                    ->name('supplier-products.destroy');
            });

        Route::middleware(
            'permission:supplier-products.map'
        )
            ->group(function (): void {
                Route::put('/supplier-products/{supplierProduct}/mapping', [
                    SupplierProductController::class,
                    'saveMapping',
                ])
                    ->name('supplier-products.mapping.store');

                Route::delete('/supplier-products/{supplierProduct}/mapping', [
                    SupplierProductController::class,
                    'destroyMapping',
                ])
                    ->name('supplier-products.mapping.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:products.view'
        )
            ->group(function (): void {
                Route::get('/products', [
                    ProductController::class,
                    'index',
                ])
                    ->name('products.index');
            });

        Route::middleware(
            'permission:products.create'
        )
            ->group(function (): void {
                Route::post('/products', [
                    ProductController::class,
                    'store',
                ])
                    ->name('products.store');
            });

        Route::middleware(
            'permission:products.update'
        )
            ->group(function (): void {
                Route::put('/products/{product}', [
                    ProductController::class,
                    'update',
                ])
                    ->name('products.update');

                Route::patch('/products/{product}/toggle', [
                    ProductController::class,
                    'toggle',
                ])
                    ->name('products.toggle');
            });

        Route::middleware(
            'permission:products.delete'
        )
            ->group(function (): void {
                Route::delete('/products/{product}', [
                    ProductController::class,
                    'destroy',
                ])
                    ->name('products.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:categories.view'
        )
            ->group(function (): void {
                Route::get('/categories', [
                    CategoryController::class,
                    'index',
                ])
                    ->name('categories.index');
            });

        Route::middleware(
            'permission:categories.create'
        )
            ->group(function (): void {
                Route::post('/categories', [
                    CategoryController::class,
                    'store',
                ])
                    ->name('categories.store');
            });

        Route::middleware(
            'permission:categories.update'
        )
            ->group(function (): void {
                Route::put('/categories/{category}', [
                    CategoryController::class,
                    'update',
                ])
                    ->name('categories.update');

                Route::patch('/categories/{category}/toggle', [
                    CategoryController::class,
                    'toggle',
                ])
                    ->name('categories.toggle');
            });

        Route::middleware(
            'permission:categories.delete'
        )
            ->group(function (): void {
                Route::delete('/categories/{category}', [
                    CategoryController::class,
                    'destroy',
                ])
                    ->name('categories.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | GAMES
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:games.view'
        )
            ->group(function (): void {
                Route::get('/games', [
                    GameController::class,
                    'index',
                ])
                    ->name('games.index');
            });

        Route::middleware(
            'permission:games.create'
        )
            ->group(function (): void {
                Route::post('/games', [
                    GameController::class,
                    'store',
                ])
                    ->name('games.store');
            });

        Route::middleware(
            'permission:games.update'
        )
            ->group(function (): void {
                Route::put('/games/{game}', [
                    GameController::class,
                    'update',
                ])
                    ->name('games.update');

                Route::patch('/games/{game}/toggle', [
                    GameController::class,
                    'toggle',
                ])
                    ->name('games.toggle');
            });

        Route::middleware(
            'permission:games.delete'
        )
            ->group(function (): void {
                Route::delete('/games/{game}', [
                    GameController::class,
                    'destroy',
                ])
                    ->name('games.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:transactions.view'
        )
            ->group(function (): void {
                Route::get('/transactions', [
                    TransactionController::class,
                    'index',
                ])
                    ->name('transactions.index');
            });

        Route::middleware(
            'permission:transactions.update'
        )
            ->group(function (): void {
                Route::put('/transactions/{transaction}/status', [
                    TransactionController::class,
                    'updateStatus',
                ])
                    ->name('transactions.update-status');
            });

        Route::middleware(
            'permission:transactions.sync-midtrans'
        )
            ->group(function (): void {
                Route::post('/transactions/{transaction}/sync-midtrans', [
                    TransactionController::class,
                    'syncMidtrans',
                ])
                    ->name('transactions.sync-midtrans');
            });

        Route::middleware('permission:testimonials.view')
            ->group(function (): void {
                Route::get('/testimonials', [
                    AdminCustomerTestimonialController::class,
                    'index',
                ])->name('testimonials.index');
            });

        Route::middleware('permission:testimonials.moderate')
            ->group(function (): void {
                Route::patch('/testimonials/{testimonial}/moderate', [
                    AdminCustomerTestimonialController::class,
                    'moderate',
                ])
                    ->whereNumber('testimonial')
                    ->name('testimonials.moderate');
            });

        Route::middleware('permission:testimonials.delete')
            ->group(function (): void {
                Route::delete('/testimonials/{testimonial}', [
                    AdminCustomerTestimonialController::class,
                    'destroy',
                ])
                    ->whereNumber('testimonial')
                    ->name('testimonials.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | PAYMENT METHODS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:payments.view'
        )
            ->group(function (): void {
                Route::get('/payments', [
                    PaymentMethodController::class,
                    'index',
                ])
                    ->name('payments.index');
            });

        Route::middleware(
            'permission:payments.create'
        )
            ->group(function (): void {
                Route::post('/payments', [
                    PaymentMethodController::class,
                    'store',
                ])
                    ->name('payments.store');
            });

        Route::middleware(
            'permission:payments.update'
        )
            ->group(function (): void {
                Route::put('/payments/{paymentMethod}', [
                    PaymentMethodController::class,
                    'update',
                ])
                    ->name('payments.update');

                Route::patch('/payments/{paymentMethod}/toggle', [
                    PaymentMethodController::class,
                    'toggle',
                ])
                    ->name('payments.toggle');
            });

        Route::middleware(
            'permission:payments.delete'
        )
            ->group(function (): void {
                Route::delete('/payments/{paymentMethod}', [
                    PaymentMethodController::class,
                    'destroy',
                ])
                    ->name('payments.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | VOUCHERS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:vouchers.view'
        )
            ->group(function (): void {
                Route::get('/vouchers', [
                    VoucherController::class,
                    'index',
                ])
                    ->name('vouchers.index');
            });

        Route::middleware(
            'permission:vouchers.create'
        )
            ->group(function (): void {
                Route::post('/vouchers', [
                    VoucherController::class,
                    'store',
                ])
                    ->name('vouchers.store');
            });

        Route::middleware(
            'permission:vouchers.update'
        )
            ->group(function (): void {
                Route::put('/vouchers/{voucher}', [
                    VoucherController::class,
                    'update',
                ])
                    ->name('vouchers.update');
            });

        Route::middleware(
            'permission:vouchers.toggle'
        )
            ->group(function (): void {
                Route::patch('/vouchers/{voucher}/toggle', [
                    VoucherController::class,
                    'toggle',
                ])
                    ->name('vouchers.toggle');
            });

        Route::middleware(
            'permission:vouchers.delete'
        )
            ->group(function (): void {
                Route::delete('/vouchers/{voucher}', [
                    VoucherController::class,
                    'destroy',
                ])
                    ->name('vouchers.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | PROMOS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:promos.view'
        )
            ->group(function (): void {
                Route::get('/promos', [
                    AdminPromoController::class,
                    'index',
                ])
                    ->name('promos.index');
            });

        Route::middleware(
            'permission:promos.create'
        )
            ->group(function (): void {
                Route::post('/promos', [
                    AdminPromoController::class,
                    'store',
                ])
                    ->name('promos.store');
            });

        Route::middleware(
            'permission:promos.update'
        )
            ->group(function (): void {
                Route::put('/promos/{promo}', [
                    AdminPromoController::class,
                    'update',
                ])
                    ->name('promos.update');
            });

        Route::middleware(
            'permission:promos.toggle'
        )
            ->group(function (): void {
                Route::patch('/promos/{promo}/toggle', [
                    AdminPromoController::class,
                    'toggle',
                ])
                    ->name('promos.toggle');
            });

        Route::middleware(
            'permission:promos.delete'
        )
            ->group(function (): void {
                Route::delete('/promos/{promo}', [
                    AdminPromoController::class,
                    'destroy',
                ])
                    ->name('promos.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | MEMBERSHIP PLANS
        |--------------------------------------------------------------------------
        |
        | Paket membership dibeli customer melalui Midtrans.
        |
        | Admin dapat mengatur:
        |
        | - nama paket
        | - harga
        | - durasi membership
        | - benefit
        | - badge
        | - urutan tampilan
        | - paket unggulan
        | - status aktif
        |
        */

        Route::middleware(
            'permission:membership-plans.view'
        )
            ->group(function (): void {
                Route::get('/membership-plans', [
                    MembershipPlanController::class,
                    'index',
                ])
                    ->name('membership-plans.index');
            });

        Route::middleware(
            'permission:membership-plans.create'
        )
            ->group(function (): void {
                Route::post('/membership-plans', [
                    MembershipPlanController::class,
                    'store',
                ])
                    ->name('membership-plans.store');
            });

        Route::middleware(
            'permission:membership-plans.update'
        )
            ->group(function (): void {
                Route::put('/membership-plans/{membershipPlan}', [
                    MembershipPlanController::class,
                    'update',
                ])
                    ->name('membership-plans.update');
            });

        Route::middleware(
            'permission:membership-plans.toggle'
        )
            ->group(function (): void {
                Route::patch('/membership-plans/{membershipPlan}/toggle', [
                    MembershipPlanController::class,
                    'toggle',
                ])
                    ->name('membership-plans.toggle');
            });

        Route::middleware(
            'permission:membership-plans.delete'
        )
            ->group(function (): void {
                Route::delete('/membership-plans/{membershipPlan}', [
                    MembershipPlanController::class,
                    'destroy',
                ])
                    ->name('membership-plans.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | MEMBERSHIP ORDERS
        |--------------------------------------------------------------------------
        |
        | Halaman monitoring pembelian membership melalui Midtrans.
        |
        | Admin dapat melihat:
        |
        | - invoice membership
        | - akun pembeli
        | - paket yang dibeli
        | - nominal transaksi
        | - payment type Midtrans
        | - status pembayaran
        | - waktu pembayaran
        | - waktu aktivasi
        | - masa berlaku membership hasil pembelian
        |
        */

        Route::middleware(
            'permission:membership-orders.view'
        )
            ->group(function (): void {
                Route::get('/membership-orders', [
                    MembershipOrderController::class,
                    'index',
                ])
                    ->name('membership-orders.index');
            });

        /*
        |--------------------------------------------------------------------------
        | WALLET DEPOSITS
        |--------------------------------------------------------------------------
        |
        | Halaman monitoring invoice deposit wallet melalui Midtrans.
        |
        | Admin dapat melihat:
        |
        | - invoice deposit
        | - customer pemilik invoice
        | - nominal deposit
        | - status pembayaran
        | - payment type Midtrans
        | - Midtrans transaction ID
        | - status saldo sudah masuk atau belum
        | - mutasi wallet hasil deposit
        | - kasus refund untuk audit manual
        |
        */

        Route::middleware(
            'permission:wallet-deposits.view'
        )
            ->group(function (): void {
                Route::get('/wallet-deposits', [
                    AdminWalletDepositController::class,
                    'index',
                ])
                    ->name('wallet-deposits.index');
            });

        /*
        |--------------------------------------------------------------------------
        | ADMIN UI PREVIEW ROUTES
        |--------------------------------------------------------------------------
        |
        | Halaman berikut masih dapat tetap memakai Route::view()
        | sampai controller CRUD masing-masing dibuat.
        |
        */

        Route::middleware(
            'permission:cms.view'
        )
            ->group(function (): void {
                Route::get('/cms', [
                    CmsBuilderController::class,
                    'index',
                ])
                    ->name('cms.index');
            });

        Route::middleware(
            'permission:cms.manage'
        )
            ->group(function (): void {
                Route::put('/cms', [
                    CmsBuilderController::class,
                    'update',
                ])
                    ->name('cms.update');
            });

        Route::middleware(
            'permission:media.view'
        )
            ->group(function (): void {
                Route::get('/media', [
                    MediaManagerController::class,
                    'index',
                ])
                    ->name('media.index');
            });

        Route::middleware(
            'permission:media.upload'
        )
            ->group(function (): void {
                Route::post('/media/upload', [
                    MediaManagerController::class,
                    'upload',
                ])
                    ->name('media.upload');

                Route::post('/media/folders', [
                    MediaManagerController::class,
                    'storeFolder',
                ])
                    ->name('media.folders.store');
            });

        Route::middleware(
            'permission:media.update'
        )
            ->group(function (): void {
                Route::put('/media/{mediaFile}', [
                    MediaManagerController::class,
                    'update',
                ])
                    ->whereNumber('mediaFile')
                    ->name('media.update');

                Route::put('/media/folders/{mediaFolder}', [
                    MediaManagerController::class,
                    'updateFolder',
                ])
                    ->whereNumber('mediaFolder')
                    ->name('media.folders.update');
            });

        Route::middleware(
            'permission:media.delete'
        )
            ->group(function (): void {
                Route::delete('/media/{mediaFile}', [
                    MediaManagerController::class,
                    'destroy',
                ])
                    ->whereNumber('mediaFile')
                    ->name('media.destroy');

                Route::delete('/media/folders/{mediaFolder}', [
                    MediaManagerController::class,
                    'destroyFolder',
                ])
                    ->whereNumber('mediaFolder')
                    ->name('media.folders.destroy');
            });

        Route::view(
            '/reports',
            'pages.admin.reports.index'
        )
            ->name('reports.index');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN CUSTOMERS MANAGEMENT
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau customer:
        |
        | - user biasa
        | - member
        | - status akun
        | - status membership
        | - saldo wallet
        | - total transaksi
        | - total spending
        | - riwayat transaksi
        | - riwayat mutasi wallet
        |
        */

        Route::get('/customers', [
            SuperAdminCustomerController::class,
            'index',
        ])
            ->middleware('permission:customers.view')
            ->name('customers.index');

        Route::middleware('permission:blogs.view')
            ->group(function (): void {
                Route::get('/blogs', [
                    AdminBlogController::class,
                    'index',
                ])
                    ->name('blogs.index');
            });

        Route::middleware('permission:blogs.create')
            ->group(function (): void {
                Route::post('/blogs', [
                    AdminBlogController::class,
                    'store',
                ])
                    ->name('blogs.store');
            });

        Route::middleware('permission:blogs.update')
            ->group(function (): void {
                Route::put('/blogs/{blog}', [
                    AdminBlogController::class,
                    'update',
                ])
                    ->whereNumber('blog')
                    ->name('blogs.update');
            });

        Route::middleware('permission:blogs.delete')
            ->group(function (): void {
                Route::delete('/blogs/{blog}', [
                    AdminBlogController::class,
                    'destroy',
                ])
                    ->whereNumber('blog')
                    ->name('blogs.destroy');
            });

        Route::view(
            '/settings',
            'pages.admin.settings.index'
        )
            ->name('settings.index');
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
    'role:super_admin',
])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        |
        | Dashboard utama Super Admin sekarang membaca data asli dari database:
        |
        | - transaksi
        | - revenue
        | - user
        | - game
        | - produk
        | - promo
        | - wallet deposit
        | - membership order
        | - payment method
        | - API integration
        | - queue jobs
        |
        */

        Route::get('/dashboard', SuperAdminDashboardController::class)
            ->middleware('permission:superadmin.dashboard.view')
            ->name('dashboard');

        Route::get('/notification-center', [
            SuperAdminNotificationCenterController::class,
            'index',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.index');

        Route::get('/notification-center/export', [
            SuperAdminNotificationCenterController::class,
            'exportCsv',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.export');

        Route::post('/notification-center/mark-read', [
            SuperAdminNotificationCenterController::class,
            'markRead',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.mark-read');

        Route::post('/notification-center/mark-all-read', [
            SuperAdminNotificationCenterController::class,
            'markAllRead',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.mark-all-read');

        Route::post('/notification-center/dismiss', [
            SuperAdminNotificationCenterController::class,
            'dismiss',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.dismiss');

        Route::post('/notification-center/restore', [
            SuperAdminNotificationCenterController::class,
            'restore',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.restore');

        Route::post('/notification-center/bulk-dismiss', [
            SuperAdminNotificationCenterController::class,
            'bulkDismiss',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.bulk-dismiss');

        Route::post('/notification-center/bulk-restore', [
            SuperAdminNotificationCenterController::class,
            'bulkRestore',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.bulk-restore');

        Route::get('/notification-center/activity-logs', [
            SuperAdminNotificationActionLogController::class,
            'index',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.logs.index');

        Route::get('/notification-center/activity-logs/export', [
            SuperAdminNotificationActionLogController::class,
            'exportCsv',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.logs.export');

        Route::post('/notification-center/security-alerts/resolve', [
            SuperAdminNotificationSecurityAlertController::class,
            'resolve',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.security-alerts.resolve');

        Route::post('/notification-center/security-alerts/reopen', [
            SuperAdminNotificationSecurityAlertController::class,
            'reopen',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.security-alerts.reopen');

        Route::get('/notification-center/security-alerts/resolved', [
            SuperAdminNotificationSecurityAlertHistoryController::class,
            'index',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.security-alerts.resolved.index');

        Route::get('/notification-center/security-alerts/resolved/export', [
            SuperAdminNotificationSecurityAlertHistoryController::class,
            'exportCsv',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.security-alerts.resolved.export');

        Route::get('/notification-center/security-report', [
            SuperAdminNotificationSecurityReportController::class,
            'index',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.security-report.index');

        Route::get('/notification-center/security-report/export', [
            SuperAdminNotificationSecurityReportController::class,
            'exportCsv',
        ])
            ->middleware('permission:notification-settings.view')
            ->name('notification-center.security-report.export');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN UI PREVIEW ROUTES
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN TRANSACTIONS MONITORING
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau seluruh transaksi:
        |
        | - guest checkout
        | - user checkout
        | - member checkout
        | - payment Midtrans
        | - payment wallet
        | - transaction logs
        | - status transaksi
        | - sinkronisasi Midtrans
        |
        */

        Route::middleware(
            'permission:transactions.view'
        )
            ->group(function (): void {
                Route::get('/transactions', [
                    SuperAdminTransactionController::class,
                    'index',
                ])
                    ->name('transactions.index');
            });

        Route::get('/transactions/export', [
            SuperAdminTransactionController::class,
            'exportCsv',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.export');

        Route::get('/transactions/{transaction}/invoice', [
            SuperAdminTransactionController::class,
            'invoice',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.invoice');

        Route::middleware(
            'permission:transactions.update-status'
        )
            ->group(function (): void {
                Route::patch('/transactions/{transaction}/status', [
                    SuperAdminTransactionController::class,
                    'updateStatus',
                ])
                    ->name('transactions.update-status');
            });

        Route::middleware(
            'permission:transactions.sync-midtrans'
        )
            ->group(function (): void {
                Route::post('/transactions/{transaction}/sync-midtrans', [
                    SuperAdminTransactionController::class,
                    'syncMidtrans',
                ])
                    ->name('transactions.sync-midtrans');
            });

        Route::get('/transactions/manual-review', [
            ManualReviewTransactionController::class,
            'index',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.manual-review.index');

        Route::get('/transactions/manual-review/export', [
            ManualReviewTransactionController::class,
            'exportCsv',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.manual-review.export');

        Route::get('/transactions/audit-timeline', [
            TransactionAuditController::class,
            'index',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.audit.index');

        Route::get('/transactions/audit-timeline/export', [
            TransactionAuditController::class,
            'exportCsv',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.audit.export');

        Route::get('/transactions/{transaction}/audit-timeline/export', [
            TransactionAuditController::class,
            'exportTransactionCsv',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.audit.transaction.export');

        Route::get('/transactions/{transaction}/audit-timeline', [
            TransactionAuditController::class,
            'show',
        ])
            ->middleware('permission:transactions.view')
            ->name('transactions.audit.show');

        Route::post('/transactions/manual-review/{payment}/resolve', [
            ManualReviewTransactionController::class,
            'resolve',
        ])
            ->middleware('permission:transactions.manage')
            ->name('transactions.manual-review.resolve');

        Route::view(
            '/customers',
            'pages.superadmin.customers.index'
        )
            ->name('customers.index');

        Route::patch('/customers/{customer}/status', [
            SuperAdminCustomerController::class,
            'updateStatus',
        ])
            ->middleware('permission:customers.update')
            ->name('customers.update-status');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN CUSTOMER ACTIVITY LOGS
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau semua aktivitas customer:
        |
        | - perubahan status customer
        | - suspend customer
        | - activate customer
        | - inactive customer
        | - actor / admin yang melakukan perubahan
        | - IP address
        | - user agent
        | - audit trail
        |
        */

        Route::get('/customer-activity-logs', [
            CustomerActivityLogController::class,
            'index',
        ])
            ->middleware('permission:activity-logs.view')
            ->name('customer-activity-logs.index');

        Route::view(
            '/products',
            'pages.superadmin.products.index'
        )
            ->name('products.index');

        Route::view(
            '/reports',
            'pages.superadmin.reports.index'
        )
            ->name('reports.index');

        Route::view(
            '/games',
            'pages.superadmin.games.index'
        )
            ->name('games.index');

        /*
        |--------------------------------------------------------------------------
        | ADMIN ACCOUNTS
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan oleh Super Admin untuk mengelola akun:
        |
        | - admin operasional
        | - super admin tambahan
        |
        | Customer biasa tidak dikelola melalui menu ini.
        | Customer akan dikelola melalui menu Customer Management.
        |
        */

        Route::middleware(
            'permission:admins.view'
        )
            ->group(function (): void {
                Route::get('/admins', [
                    AdminAccountController::class,
                    'index',
                ])
                    ->name('admins.index');
            });

        Route::middleware(
            'permission:admins.create'
        )
            ->group(function (): void {
                Route::post('/admins', [
                    AdminAccountController::class,
                    'store',
                ])
                    ->name('admins.store');
            });

        Route::middleware(
            'permission:admins.update'
        )
            ->group(function (): void {
                Route::put('/admins/{adminAccount}', [
                    AdminAccountController::class,
                    'update',
                ])
                    ->name('admins.update');

                Route::put('/admins/{adminAccount}/password', [
                    AdminAccountController::class,
                    'resetPassword',
                ])
                    ->name('admins.reset-password');

                Route::patch('/admins/{adminAccount}/toggle-status', [
                    AdminAccountController::class,
                    'toggleStatus',
                ])
                    ->name('admins.toggle-status');
            });

        Route::middleware(
            'permission:admins.delete'
        )
            ->group(function (): void {
                Route::delete('/admins/{adminAccount}', [
                    AdminAccountController::class,
                    'destroy',
                ])
                    ->name('admins.destroy');
            });

        Route::view(
            '/licenses',
            'pages.superadmin.licenses.index'
        )
            ->name('licenses.index');

        Route::view(
            '/themes',
            'pages.superadmin.themes.index'
        )
            ->name('themes.index');

        Route::view(
            '/monitoring',
            'pages.superadmin.monitoring.index'
        )
            ->name('monitoring.index');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN QUEUE MONITORING
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau queue Laravel:
        |
        | - pending jobs
        | - failed jobs
        | - queue connection
        | - payload job
        | - exception failed jobs
        | - statistik queue
        | - status tabel jobs
        | - status tabel failed_jobs
        |
        */

        Route::get('/queue-monitoring', [
            QueueMonitoringController::class,
            'index',
        ])
            ->middleware('permission:queue-monitoring.view')
            ->name('queue-monitoring.index');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN GLOBAL ACTIVITY LOGS
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau log global:
        |
        | - customer activity logs
        | - transaction logs
        | - failed jobs
        | - laravel.log
        | - audit trail sistem
        |
        */

        Route::get('/activity-logs', [
            ActivityLogController::class,
            'index',
        ])
            ->middleware('permission:activity-logs.view')
            ->name('activity-logs.index');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN SECURITY LOGS
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau aktivitas keamanan:
        |
        | - admin account security snapshot
        | - status akun admin
        | - customer suspend / inactive logs
        | - failed jobs yang berhubungan dengan auth/security
        | - Laravel log yang berhubungan dengan security
        | - security configuration check
        |
        */

        Route::get('/security-logs', [
            SecurityLogController::class,
            'index',
        ])
            ->middleware('permission:security-logs.view')
            ->name('security-logs.index');

        /*
        |--------------------------------------------------------------------------
        | ROLES & PERMISSIONS
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan oleh Super Admin untuk:
        |
        | - melihat role system;
        | - membuat custom role;
        | - mengatur permission custom role;
        | - menghapus custom role yang belum dipakai;
        | - melihat jumlah user/admin pada setiap role.
        |
        | Role system seperti user, member, admin, dan super_admin
        | dilindungi agar tidak sembarang diedit dari panel.
        |
        */

        Route::middleware(
            'permission:roles.view'
        )
            ->group(function (): void {
                Route::get('/roles', [
                    RolePermissionController::class,
                    'index',
                ])
                    ->name('roles.index');
            });

        Route::middleware(
            'permission:roles.manage'
        )
            ->group(function (): void {
                Route::post('/roles', [
                    RolePermissionController::class,
                    'store',
                ])
                    ->name('roles.store');

                Route::put('/roles/{role}', [
                    RolePermissionController::class,
                    'update',
                ])
                    ->name('roles.update');

                Route::delete('/roles/{role}', [
                    RolePermissionController::class,
                    'destroy',
                ])
                    ->name('roles.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN BACKUP & MAINTENANCE
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau:
        |
        | - maintenance mode
        | - folder backup
        | - file backup
        | - storage usage
        | - database backup helper
        | - cache status
        | - command helper backup
        | - command helper maintenance
        |
        */

        Route::get('/backups', [
            BackupMaintenanceController::class,
            'index',
        ])
            ->middleware('permission:backups.view')
            ->name('backups.index');

        Route::view(
            '/seo-analytics',
            'pages.superadmin.seo-analytics.index'
        )
            ->name('seo-analytics.index');

        Route::view(
            '/api-settings',
            'pages.superadmin.api-settings.index'
        )
            ->name('api-settings.index');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN SYSTEM SETTINGS
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk mengatur konfigurasi umum:
        |
        | - nama website
        | - brand
        | - kontak support
        | - SEO dasar
        | - checkout settings
        | - maintenance preview
        | - footer
        |
        */

        Route::get('/system-settings', [
            SystemSettingController::class,
            'index',
        ])
            ->middleware('permission:system-settings.view')
            ->name('system-settings.index');

        Route::post('/system-settings/clear-cache', [
            SystemSettingController::class,
            'clearCache',
        ])
            ->middleware('permission:system-settings.manage')
            ->name('system-settings.clear-cache');

        Route::put('/system-settings', [
            SystemSettingController::class,
            'update',
        ])
            ->middleware('permission:system-settings.manage')
            ->name('system-settings.update');

        Route::view(
            '/notification-settings',
            'pages.superadmin.notification-settings.index'
        )
            ->name('notification-settings.index');

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN SYSTEM HEALTH
        |--------------------------------------------------------------------------
        |
        | Modul ini digunakan Super Admin untuk memantau kondisi teknis sistem:
        |
        | - database connection
        | - tabel penting database
        | - queue jobs
        | - failed jobs
        | - cache
        | - storage permission
        | - public storage link
        | - laravel log
        | - environment
        | - security config
        | - server info
        |
        */

        Route::get('/system-health', [
            SystemHealthController::class,
            'index',
        ])
            ->middleware('permission:system-health.view')
            ->name('system-health.index');

        /*
        |--------------------------------------------------------------------------
        | PROMO MONITORING
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:promos.monitor'
        )
            ->group(function (): void {
                Route::get('/promotions', [
                    PromoMonitoringController::class,
                    'index',
                ])
                    ->name('promos.index');
            });

        /*
        |--------------------------------------------------------------------------
        | API INTEGRATIONS
        |--------------------------------------------------------------------------
        */

        Route::middleware(
            'permission:integrations.view'
        )
            ->group(function (): void {
                Route::get('/integrations', [
                    ApiIntegrationController::class,
                    'index',
                ])
                    ->name('integrations.index');
            });

        Route::middleware(
            'permission:integrations.update'
        )
            ->group(function (): void {
                Route::put('/integrations/{integration}', [
                    ApiIntegrationController::class,
                    'update',
                ])
                    ->name('integrations.update');

                Route::post('/integrations/{integration}/regenerate-webhook-secret', [
                    ApiIntegrationController::class,
                    'regenerateWebhookSecret',
                ])
                    ->name('integrations.regenerate-webhook-secret');
            });

        Route::middleware(
            'permission:integrations.test'
        )
            ->group(function (): void {
                Route::post('/integrations/{integration}/test', [
                    ApiIntegrationController::class,
                    'test',
                ])
                    ->name('integrations.test');
            });
    });
