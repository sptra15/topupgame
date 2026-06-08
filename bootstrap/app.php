<?php

use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /**
         * Arahkan guest yang membuka dashboard menuju login.
         */
        $middleware->redirectGuestsTo(
            fn (Request $request): string => route('login')
        );

        /**
         * Arahkan user yang sudah login ketika membuka
         * halaman login atau register menuju /panel.
         */
        $middleware->redirectUsersTo(
            fn (Request $request): string => route('panel')
        );

        /**
         * Kecualikan webhook Midtrans dari validasi CSRF.
         *
         * Request webhook dikirim langsung oleh server Midtrans,
         * sehingga tidak membawa token CSRF dari form Blade.
         */
        $middleware->validateCsrfTokens(
            except: [
                'payments/midtrans/notification',
            ]
        );

        /**
         * Daftarkan middleware alias proyek.
         */
        $middleware->alias([
            'active.account' => EnsureAccountIsActive::class,

            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
