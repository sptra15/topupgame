<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\RedirectIfMaintenancePreviewEnabled;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(
    basePath: dirname(
        __DIR__
    )
)
    ->withRouting(
        web:
            __DIR__
            .'/../routes/web.php',

        commands:
            __DIR__
            .'/../routes/console.php',

        health:
            '/up',
    )
    ->withMiddleware(
        function (
            Middleware $middleware
        ): void {
            /*
            |--------------------------------------------------------------------------
            | AUTHENTICATION REDIRECTS
            |--------------------------------------------------------------------------
            */

            /**
             * Guest yang membuka halaman terproteksi diarahkan
             * menuju halaman login.
             */
            $middleware->redirectGuestsTo(
                fn (
                    Request $request
                ): string =>
                    route(
                        'login'
                    )
            );

            /**
             * User yang sudah login tidak perlu membuka login atau
             * register kembali.
             *
             * Setelah autentikasi, user diarahkan menuju panel sesuai role.
             */
            $middleware->redirectUsersTo(
                fn (
                    Request $request
                ): string =>
                    route(
                        'panel'
                    )
            );

            /*
            |--------------------------------------------------------------------------
            | CSRF EXCLUSIONS FOR EXTERNAL WEBHOOKS
            |--------------------------------------------------------------------------
            |
            | Webhook dipanggil langsung oleh server provider.
            |
            | Provider tidak mempunyai token CSRF dari halaman Blade,
            | sehingga URI webhook harus dikecualikan dari validasi CSRF.
            |
            | Keamanan webhook tetap diperiksa pada service:
            |
            | - Midtrans top up:
            |   signature_key SHA-512
            |
            | - Midtrans membership:
            |   signature_key SHA-512
            |
            | - Midtrans wallet deposit:
            |   signature_key SHA-512
            |
            */

            $middleware->preventRequestForgery(
                except: [
                    /**
                     * Webhook pembayaran top up Midtrans.
                     */
                    'payments/midtrans/notification',

                    /**
                     * Webhook pembelian membership Midtrans.
                     */
                    'webhooks/midtrans/membership',

                    /**
                     * Webhook pembayaran deposit saldo wallet Midtrans.
                     */
                    'webhooks/midtrans/wallet-deposit',
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | PROJECT MIDDLEWARE ALIASES
            |--------------------------------------------------------------------------
            */

            $middleware->alias([
                /**
                 * Menolak akses akun yang dinonaktifkan.
                 */
                'active.account' =>
                    EnsureAccountIsActive::class,
                    
                'maintenance.preview' =>
                    RedirectIfMaintenancePreviewEnabled::class,
                    
                /**
                 * Middleware Spatie Permission.
                 */
                'role' =>
                    RoleMiddleware::class,

                'permission' =>
                    PermissionMiddleware::class,

                'role_or_permission' =>
                    RoleOrPermissionMiddleware::class,
                
            ]);
        }
    )
    ->withExceptions(
        function (
            Exceptions $exceptions
        ): void {
            //
        }
    )
    ->create();
