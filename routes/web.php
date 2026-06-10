<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\SupplierProductController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\MemberUpgradeController as AdminMemberUpgradeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Dashboard\MembershipController;
use App\Http\Controllers\Dashboard\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Dashboard\TransactionController as CustomerTransactionController;
use App\Http\Controllers\Dashboard\ProfileController as CustomerProfileController;
use App\Http\Controllers\Dashboard\SettingsController as CustomerSettingsController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Dashboard\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Dashboard\WalletController as CustomerWalletController;
use App\Http\Controllers\Frontend\GuestCheckoutController;
use App\Http\Controllers\Frontend\PaymentStatusController;
use App\Http\Controllers\Frontend\PromoController as FrontendPromoController;
use App\Http\Controllers\Frontend\TransactionCheckController;
use App\Http\Controllers\Frontend\VoucherPreviewController;
use App\Http\Controllers\Public\GameCatalogController;
use App\Http\Controllers\SuperAdmin\ApiIntegrationController;
use App\Http\Controllers\SuperAdmin\PromoMonitoringController;
use App\Http\Controllers\Webhook\MidtransNotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC WEBHOOK ROUTES
|--------------------------------------------------------------------------
|
| Endpoint ini dipanggil langsung oleh server payment gateway.
| Route tidak boleh dimasukkan ke group auth.
|
*/

Route::post('/payments/midtrans/notification', [
    MidtransNotificationController::class,
    '__invoke',
])
    ->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| PUBLIC FRONTEND ROUTES
|--------------------------------------------------------------------------
|
| Guest tetap dapat membuka homepage, melihat game, checkout,
| melihat promo, dan mengecek status transaksi tanpa membuat akun.
|
*/

Route::view('/', 'pages.public.home')
    ->name('home');

Route::get('/games', [
    GameCatalogController::class,
    'index',
])
    ->name('games.index');

Route::get('/games/{game:slug}', [
    GameCatalogController::class,
    'show',
])
    ->name('games.show');

Route::get('/promo', [
    FrontendPromoController::class,
    'index',
])
    ->name('promo.index');

Route::view('/news', 'pages.public.news')
    ->name('news');

Route::view('/checkout', 'pages.public.checkout')
    ->name('checkout');

Route::post('/checkout/order', [
    GuestCheckoutController::class,
    'store',
])
    ->middleware([
        'throttle:10,1',
    ])
    ->name('checkout.store');

Route::get('/payment-status/{invoice}', [
    PaymentStatusController::class,
    'show',
])
    ->name('payment.status');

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
        'throttle:20,1',
    ])
    ->name('transaction.search');

Route::view('/maintenance-preview', 'pages.public.maintenance-preview')
    ->name('maintenance.preview');

Route::view('/ui-test/states', 'pages.public.ui-state-test')
    ->name('ui.states.test');

Route::view('/ui-test/components', 'pages.public.ui-component-test')
    ->name('ui.components.test');

/*
|--------------------------------------------------------------------------
| PUBLIC VOUCHER PREVIEW ROUTE
|--------------------------------------------------------------------------
|
| Digunakan oleh halaman detail game untuk memeriksa voucher secara live.
| Route tetap publik agar dapat digunakan oleh guest maupun user login.
|
*/

Route::post('/voucher/preview', [
    VoucherPreviewController::class,
    '__invoke',
])
    ->middleware([
        'throttle:20,1',
    ])
    ->name('voucher.preview');

/*
|--------------------------------------------------------------------------
| GUEST AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
|
| Route berikut hanya dapat dibuka oleh customer yang belum login.
|
*/

Route::middleware('guest')
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | Login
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
        | Register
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
        | Forgot Password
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
        | Reset Password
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
        | OTP Preview
        |--------------------------------------------------------------------------
        |
        | Backend OTP dibuat pada tahap keamanan lanjutan.
        |
        */

        Route::view('/otp', 'pages.auth.otp')
            ->name('otp');
    });

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES WITHOUT VERIFIED MIDDLEWARE
|--------------------------------------------------------------------------
|
| Logout dan verifikasi email tetap dapat digunakan oleh user yang
| emailnya belum diverifikasi.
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
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [
            AuthenticatedSessionController::class,
            'destroy',
        ])
            ->name('logout');

        /*
        |--------------------------------------------------------------------------
        | Email Verification Notice
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/email/verify',
            EmailVerificationPromptController::class
        )
            ->name('verification.notice');

        /*
        |--------------------------------------------------------------------------
        | Email Verification Handler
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
        | Resend Email Verification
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
| Setelah login, user diarahkan menuju panel yang sesuai dengan role.
|
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
])
    ->group(function (): void {
        Route::get('/panel', DashboardRedirectController::class)
            ->name('panel');
    });

/*
|--------------------------------------------------------------------------
| USER, MEMBER, AND SUPER ADMIN CUSTOMER DASHBOARD ROUTES
|--------------------------------------------------------------------------
|
| Dashboard customer dapat dibuka oleh:
| - user
| - member
| - super_admin
|
| Super admin diberi akses agar dapat melihat tampilan customer
| tanpa harus memiliki role user.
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
        | Customer Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/', [
            CustomerDashboardController::class,
            'index',
        ])
            ->name('index');

        /*
        |--------------------------------------------------------------------------
        | Transactions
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
        | CUSTOMER NOTIFICATIONS
        |--------------------------------------------------------------------------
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
        | Vouchers
        |--------------------------------------------------------------------------
        */

        Route::view(
            '/vouchers',
            'pages.dashboard.vouchers'
        )
            ->name('vouchers');

        /*
        |--------------------------------------------------------------------------
        | Membership Preview
        |--------------------------------------------------------------------------
        |
        | Super admin boleh membuka halaman membership untuk melihat UI.
        |
        */

        Route::get('/membership', [
            MembershipController::class,
            'index',
        ])
            ->name('membership');

        /*
        |--------------------------------------------------------------------------
        | Membership Write Actions
        |--------------------------------------------------------------------------
        |
        | Hanya user dan member yang boleh membuat atau membatalkan
        | pengajuan membership.
        |
        | Super admin hanya mendapatkan akses preview.
        |
        */

        Route::middleware([
            'role:user|member',
        ])
            ->group(function (): void {
                Route::post('/membership', [
                    MembershipController::class,
                    'store',
                ])
                    ->name('membership.store');

                Route::delete('/membership/{memberUpgradeRequest}', [
                    MembershipController::class,
                    'cancel',
                ])
                    ->name('membership.cancel');
            });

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

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER SETTINGS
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
    });

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
|
| Super admin juga dapat membuka route admin karena memiliki akses
| operasional yang sama dengan admin.
|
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
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::view('/dashboard', 'pages.admin.dashboard')
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Supplier Products
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:supplier-products.view')
            ->group(function (): void {
                Route::get('/supplier-products', [
                    SupplierProductController::class,
                    'index',
                ])
                    ->name('supplier-products.index');
            });

        Route::middleware('permission:supplier-products.create')
            ->group(function (): void {
                Route::post('/supplier-products', [
                    SupplierProductController::class,
                    'store',
                ])
                    ->name('supplier-products.store');
            });

        Route::middleware('permission:supplier-products.update')
            ->group(function (): void {
                Route::put('/supplier-products/{supplierProduct}', [
                    SupplierProductController::class,
                    'update',
                ])
                    ->name('supplier-products.update');
            });

        Route::middleware('permission:supplier-products.delete')
            ->group(function (): void {
                Route::delete('/supplier-products/{supplierProduct}', [
                    SupplierProductController::class,
                    'destroy',
                ])
                    ->name('supplier-products.destroy');
            });

        Route::middleware('permission:supplier-products.map')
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
        | Products
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:products.view')
            ->group(function (): void {
                Route::get('/products', [
                    ProductController::class,
                    'index',
                ])
                    ->name('products.index');
            });

        Route::middleware('permission:products.create')
            ->group(function (): void {
                Route::post('/products', [
                    ProductController::class,
                    'store',
                ])
                    ->name('products.store');
            });

        Route::middleware('permission:products.update')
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

        Route::middleware('permission:products.delete')
            ->group(function (): void {
                Route::delete('/products/{product}', [
                    ProductController::class,
                    'destroy',
                ])
                    ->name('products.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:categories.view')
            ->group(function (): void {
                Route::get('/categories', [
                    CategoryController::class,
                    'index',
                ])
                    ->name('categories.index');
            });

        Route::middleware('permission:categories.create')
            ->group(function (): void {
                Route::post('/categories', [
                    CategoryController::class,
                    'store',
                ])
                    ->name('categories.store');
            });

        Route::middleware('permission:categories.update')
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

        Route::middleware('permission:categories.delete')
            ->group(function (): void {
                Route::delete('/categories/{category}', [
                    CategoryController::class,
                    'destroy',
                ])
                    ->name('categories.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Games
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:games.view')
            ->group(function (): void {
                Route::get('/games', [
                    GameController::class,
                    'index',
                ])
                    ->name('games.index');
            });

        Route::middleware('permission:games.create')
            ->group(function (): void {
                Route::post('/games', [
                    GameController::class,
                    'store',
                ])
                    ->name('games.store');
            });

        Route::middleware('permission:games.update')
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

        Route::middleware('permission:games.delete')
            ->group(function (): void {
                Route::delete('/games/{game}', [
                    GameController::class,
                    'destroy',
                ])
                    ->name('games.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Transactions
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:transactions.view')
            ->group(function (): void {
                Route::get('/transactions', [
                    TransactionController::class,
                    'index',
                ])
                    ->name('transactions.index');
            });

        Route::middleware('permission:transactions.update')
            ->group(function (): void {
                Route::put('/transactions/{transaction}/status', [
                    TransactionController::class,
                    'updateStatus',
                ])
                    ->name('transactions.update-status');
            });

        Route::middleware('permission:transactions.sync-midtrans')
            ->group(function (): void {
                Route::post('/transactions/{transaction}/sync-midtrans', [
                    TransactionController::class,
                    'syncMidtrans',
                ])
                    ->name('transactions.sync-midtrans');
            });

        /*
        |--------------------------------------------------------------------------
        | Payment Methods
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:payments.view')
            ->group(function (): void {
                Route::get('/payments', [
                    PaymentMethodController::class,
                    'index',
                ])
                    ->name('payments.index');
            });

        Route::middleware('permission:payments.create')
            ->group(function (): void {
                Route::post('/payments', [
                    PaymentMethodController::class,
                    'store',
                ])
                    ->name('payments.store');
            });

        Route::middleware('permission:payments.update')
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

        Route::middleware('permission:payments.delete')
            ->group(function (): void {
                Route::delete('/payments/{paymentMethod}', [
                    PaymentMethodController::class,
                    'destroy',
                ])
                    ->name('payments.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Vouchers
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:vouchers.view')
            ->group(function (): void {
                Route::get('/vouchers', [
                    VoucherController::class,
                    'index',
                ])
                    ->name('vouchers.index');
            });

        Route::middleware('permission:vouchers.create')
            ->group(function (): void {
                Route::post('/vouchers', [
                    VoucherController::class,
                    'store',
                ])
                    ->name('vouchers.store');
            });

        Route::middleware('permission:vouchers.update')
            ->group(function (): void {
                Route::put('/vouchers/{voucher}', [
                    VoucherController::class,
                    'update',
                ])
                    ->name('vouchers.update');
            });

        Route::middleware('permission:vouchers.toggle')
            ->group(function (): void {
                Route::patch('/vouchers/{voucher}/toggle', [
                    VoucherController::class,
                    'toggle',
                ])
                    ->name('vouchers.toggle');
            });

        Route::middleware('permission:vouchers.delete')
            ->group(function (): void {
                Route::delete('/vouchers/{voucher}', [
                    VoucherController::class,
                    'destroy',
                ])
                    ->name('vouchers.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Promo Campaigns
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:promos.view')
            ->group(function (): void {
                Route::get('/promos', [
                    AdminPromoController::class,
                    'index',
                ])
                    ->name('promos.index');
            });

        Route::middleware('permission:promos.create')
            ->group(function (): void {
                Route::post('/promos', [
                    AdminPromoController::class,
                    'store',
                ])
                    ->name('promos.store');
            });

        Route::middleware('permission:promos.update')
            ->group(function (): void {
                Route::put('/promos/{promo}', [
                    AdminPromoController::class,
                    'update',
                ])
                    ->name('promos.update');
            });

        Route::middleware('permission:promos.toggle')
            ->group(function (): void {
                Route::patch('/promos/{promo}/toggle', [
                    AdminPromoController::class,
                    'toggle',
                ])
                    ->name('promos.toggle');
            });

        Route::middleware('permission:promos.delete')
            ->group(function (): void {
                Route::delete('/promos/{promo}', [
                    AdminPromoController::class,
                    'destroy',
                ])
                    ->name('promos.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | UI Preview Routes
        |--------------------------------------------------------------------------
        |
        | Route berikut masih menggunakan view statis.
        | Backend-nya dapat dikembangkan bertahap.
        |
        */

        Route::view('/cms', 'pages.admin.cms.index')
            ->name('cms.index');

        Route::view('/media', 'pages.admin.media.index')
            ->name('media.index');

        Route::view('/reports', 'pages.admin.reports.index')
            ->name('reports.index');

        Route::view('/customers', 'pages.admin.customers.index')
            ->name('customers.index');

        Route::view('/blogs', 'pages.admin.blogs.index')
            ->name('blogs.index');

        Route::view('/settings', 'pages.admin.settings.index')
            ->name('settings.index');


        /*
        |--------------------------------------------------------------------------
        | Member Upgrade Requests
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:member-upgrades.view')
            ->group(function (): void {
                Route::get('/member-upgrades', [
                    AdminMemberUpgradeController::class,
                    'index',
                ])
                    ->name('member-upgrades.index');
            });

        Route::middleware('permission:member-upgrades.review')
            ->group(function (): void {
                Route::put('/member-upgrades/{memberUpgradeRequest}/review', [
                    AdminMemberUpgradeController::class,
                    'review',
                ])
                    ->name('member-upgrades.review');
            });
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN PANEL ROUTES
|--------------------------------------------------------------------------
|
| Route berikut hanya dapat dibuka oleh super admin.
|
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
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::view('/dashboard', 'pages.superadmin.dashboard')
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | UI Preview Routes
        |--------------------------------------------------------------------------
        |
        | Sebagian halaman berikut masih menggunakan view statis.
        | Backend dapat dikembangkan bertahap.
        |
        */

        Route::view('/transactions', 'pages.superadmin.transactions.index')
            ->name('transactions.index');

        Route::view('/customers', 'pages.superadmin.customers.index')
            ->name('customers.index');

        Route::view('/products', 'pages.superadmin.products.index')
            ->name('products.index');

        /*
        |--------------------------------------------------------------------------
        | Promo Monitoring
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:promos.monitor')
            ->group(function (): void {
                Route::get('/promotions', [
                    PromoMonitoringController::class,
                    'index',
                ])
                    ->name('promos.index');
            });

        /*
        |--------------------------------------------------------------------------
        | Additional UI Preview Routes
        |--------------------------------------------------------------------------
        */

        Route::view('/reports', 'pages.superadmin.reports.index')
            ->name('reports.index');

        Route::view('/games', 'pages.superadmin.games.index')
            ->name('games.index');

        Route::view('/admins', 'pages.superadmin.admins.index')
            ->name('admins.index');

        Route::view('/licenses', 'pages.superadmin.licenses.index')
            ->name('licenses.index');

        Route::view('/themes', 'pages.superadmin.themes.index')
            ->name('themes.index');

        Route::view('/monitoring', 'pages.superadmin.monitoring.index')
            ->name('monitoring.index');

        Route::view('/activity-logs', 'pages.superadmin.activity-logs.index')
            ->name('activity-logs.index');

        Route::view('/security-logs', 'pages.superadmin.security-logs.index')
            ->name('security-logs.index');

        Route::view('/roles', 'pages.superadmin.roles.index')
            ->name('roles.index');

        Route::view('/backups', 'pages.superadmin.backups.index')
            ->name('backups.index');

        Route::view('/seo-analytics', 'pages.superadmin.seo-analytics.index')
            ->name('seo-analytics.index');

        Route::view('/api-settings', 'pages.superadmin.api-settings.index')
            ->name('api-settings.index');

        Route::view('/system-settings', 'pages.superadmin.system-settings.index')
            ->name('system-settings.index');

        Route::view('/notification-settings', 'pages.superadmin.notification-settings.index')
            ->name('notification-settings.index');

        Route::view('/system-health', 'pages.superadmin.system-health.index')
            ->name('system-health.index');

        /*
        |--------------------------------------------------------------------------
        | API Integrations
        |--------------------------------------------------------------------------
        */

        Route::middleware('permission:integrations.view')
            ->group(function (): void {
                Route::get('/integrations', [
                    ApiIntegrationController::class,
                    'index',
                ])
                    ->name('integrations.index');
            });

        Route::middleware('permission:integrations.update')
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

        Route::middleware('permission:integrations.test')
            ->group(function (): void {
                Route::post('/integrations/{integration}/test', [
                    ApiIntegrationController::class,
                    'test',
                ])
                    ->name('integrations.test');
            });
    });
