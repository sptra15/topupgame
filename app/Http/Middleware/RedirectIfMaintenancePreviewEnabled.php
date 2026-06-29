<?php

namespace App\Http\Middleware;

use App\Support\SystemSettingManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RedirectIfMaintenancePreviewEnabled
{
    /**
     * Handle request ketika maintenance preview aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $this->shouldBypass(
                request:
                    $request,
            )
        ) {
            return $next(
                $request
            );
        }

        if (
            ! $this->isMaintenancePreviewEnabled()
        ) {
            return $next(
                $request
            );
        }

        if (
            $this->userCanBypassMaintenance(
                request:
                    $request,
            )
        ) {
            return $next(
                $request
            );
        }

        return redirect()
            ->route(
                'maintenance.preview'
            );
    }

    /**
     * Route yang tidak boleh diarahkan ke maintenance.
     */
    private function shouldBypass(Request $request): bool
    {
        /*
        |--------------------------------------------------------------------------
        | BYPASS BY ROUTE NAME
        |--------------------------------------------------------------------------
        */

        if (
            $request->routeIs(
                'maintenance.preview'
            )
        ) {
            return true;
        }

        if (
            $request->routeIs(
                'login',
                'register',
                'logout',
                'password.*',
                'verification.*',
                'panel'
            )
        ) {
            return true;
        }

        if (
            $request->routeIs(
                'superadmin.*'
            )
        ) {
            return true;
        }

        if (
            $request->routeIs(
                'admin.*'
            )
        ) {
            return true;
        }

        if (
            $request->routeIs(
                'midtrans.notification',
                'webhooks.*'
            )
        ) {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | BYPASS BY PATH
        |--------------------------------------------------------------------------
        |
        | Asset, Vite, storage, dan endpoint internal tidak perlu diarahkan.
        |
        */

        if (
            $request->is(
                'maintenance-preview',
                'login',
                'register',
                'logout',
                'forgot-password',
                'reset-password*',
                'email/verify*',
                'payments/midtrans/notification',
                'webhooks/*',
                'build/*',
                'assets/*',
                'storage/*',
                'favicon.ico',
                'robots.txt',
                'up'
            )
        ) {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | AJAX / JSON REQUEST
        |--------------------------------------------------------------------------
        |
        | Request JSON jangan redirect HTML agar tidak merusak response API/frontend.
        |
        */

        if (
            $request->expectsJson()
            ||
            $request->isJson()
        ) {
            return true;
        }

        return false;
    }

    /**
     * Cek apakah maintenance preview aktif dari System Settings.
     */
    private function isMaintenancePreviewEnabled(): bool
    {
        try {
            if (
                ! Schema::hasTable(
                    'system_settings'
                )
            ) {
                return false;
            }

            /** @var SystemSettingManager $manager */
            $manager =
                app(
                    SystemSettingManager::class
                );

            $maintenance =
                $manager->maintenance();

            return (bool) (
                $maintenance[
                    'preview_enabled'
                ]
                ??
                false
            );
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * User yang boleh tetap masuk ketika maintenance preview aktif.
     */
    private function userCanBypassMaintenance(Request $request): bool
    {
        $user =
            $request->user();

        if (! $user) {
            return false;
        }

        if (
            method_exists(
                $user,
                'hasRole'
            )
            &&
            $user->hasRole(
                'super_admin'
            )
        ) {
            return true;
        }

        if (
            method_exists(
                $user,
                'can'
            )
            &&
            $user->can(
                'system-settings.manage'
            )
        ) {
            return true;
        }

        return false;
    }
}