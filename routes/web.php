<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Public\GameCatalogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC FRONTEND ROUTES
|--------------------------------------------------------------------------
|
| Guest tetap dapat membuka homepage, melihat game, checkout,
| dan mengecek status transaksi tanpa membuat akun.
|
*/

Route::view('/', 'pages.public.home')
    ->name('home');

Route::get('/games', [
    GameCatalogController::class,
    'index',
])->name('games.index');

Route::get('/games/{game:slug}', [
    GameCatalogController::class,
    'show',
])->name('games.show');

Route::view('/promo', 'pages.public.promo')
    ->name('promo.index');

Route::view('/news', 'pages.public.news')
    ->name('news');

Route::view('/cek-transaksi', 'pages.public.transaction-check')
    ->name('transaction.check');

Route::view('/checkout', 'pages.public.checkout')
    ->name('checkout');

Route::view('/payment-status', 'pages.public.payment-status')
    ->name('payment.status');

Route::view('/maintenance-preview', 'pages.public.maintenance-preview')
    ->name('maintenance.preview');

Route::view('/ui-test/states', 'pages.public.ui-state-test')
    ->name('ui.states.test');

Route::view('/ui-test/components', 'pages.public.ui-component-test')
    ->name('ui.components.test');


/*
|--------------------------------------------------------------------------
| GUEST AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ])->name('login.store');

    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */
    Route::get('/register', [
        RegisteredUserController::class,
        'create',
    ])->name('register');

    Route::post('/register', [
        RegisteredUserController::class,
        'store',
    ])->name('register.store');

    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */
    Route::get('/forgot-password', [
        PasswordResetLinkController::class,
        'create',
    ])->name('password.request');

    Route::post('/forgot-password', [
        PasswordResetLinkController::class,
        'store',
    ])->name('password.email');

    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */
    Route::get('/reset-password/{token}', [
        NewPasswordController::class,
        'create',
    ])->name('password.reset');

    Route::post('/reset-password', [
        NewPasswordController::class,
        'store',
    ])->name('password.update');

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
| Logout harus tetap dapat digunakan oleh user yang emailnya
| belum diverifikasi.
|
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
])->group(function (): void {
    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */
    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy',
    ])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Email Verification Notice
    |--------------------------------------------------------------------------
    */
    Route::get('/email/verify', EmailVerificationPromptController::class)
        ->name('verification.notice');

    /*
    |--------------------------------------------------------------------------
    | Email Verification Handler
    |--------------------------------------------------------------------------
    */
    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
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
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
])->group(function (): void {
    Route::get('/panel', DashboardRedirectController::class)
        ->name('panel');
});


/*
|--------------------------------------------------------------------------
| USER AND MEMBER DASHBOARD ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'active.account',
    'auth.session',
    'verified',
    'role:user|member',
])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function (): void {
        Route::view('/', 'pages.dashboard.index')
            ->name('index');

        Route::view('/transactions', 'pages.dashboard.transactions')
            ->name('transactions');

        Route::view('/wallet', 'pages.dashboard.wallet')
            ->name('wallet');

        Route::view('/vouchers', 'pages.dashboard.vouchers')
            ->name('vouchers');

        Route::view('/membership', 'pages.dashboard.membership')
            ->name('membership');

        Route::view('/notifications', 'pages.dashboard.notifications')
            ->name('notifications');

        Route::view('/settings', 'pages.dashboard.settings')
            ->name('settings');

        Route::view('/profile', 'pages.dashboard.profile')
            ->name('profile');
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
        Route::view('/dashboard', 'pages.admin.dashboard')
            ->name('dashboard');

        Route::view('/products', 'pages.admin.products.index')
            ->name('products.index');

        Route::view('/games', 'pages.admin.games.index')
            ->name('games.index');

        Route::view('/categories', 'pages.admin.categories.index')
            ->name('categories.index');

        Route::view('/transactions', 'pages.admin.transactions.index')
            ->name('transactions.index');

        Route::view('/payments', 'pages.admin.payments.index')
            ->name('payments.index');

        Route::view('/promos', 'pages.admin.promos.index')
            ->name('promos.index');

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
        Route::view('/dashboard', 'pages.superadmin.dashboard')
            ->name('dashboard');

        Route::view('/transactions', 'pages.superadmin.transactions.index')
            ->name('transactions.index');

        Route::view('/customers', 'pages.superadmin.customers.index')
            ->name('customers.index');

        Route::view('/products', 'pages.superadmin.products.index')
            ->name('products.index');

        Route::view('/promotions', 'pages.superadmin.promos.index')
            ->name('promos.index');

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
    });
