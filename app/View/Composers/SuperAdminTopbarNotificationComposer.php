<?php

namespace App\View\Composers;

use App\Services\SuperAdminTopbarNotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class SuperAdminTopbarNotificationComposer
{
    /**
     * Inject data notifikasi ke topbar Super Admin.
     */
    public function compose(View $view): void
    {
        $view->with(
            'superadminTopbarNotifications',
            $this->summary()
        );
    }

    /**
     * Ambil ringkasan notifikasi dengan aman.
     *
     * @return array<string, mixed>
     */
    private function summary(): array
    {
        try {
            $user =
                Auth::user();

            if (! $user) {
                return $this->emptySummary();
            }

            if (
                method_exists(
                    $user,
                    'hasRole'
                )
                &&
                ! $user->hasRole(
                    'super_admin'
                )
            ) {
                return $this->emptySummary();
            }

            return app(
                SuperAdminTopbarNotificationService::class
            )
                ->summary();
        } catch (Throwable) {
            return $this->emptySummary();
        }
    }

    /**
     * Fallback data kosong.
     *
     * @return array<string, mixed>
     */
    private function emptySummary(): array
    {
        return [
            'total' =>
                0,

            'danger' =>
                0,

            'warning' =>
                0,

            'items' =>
                [],

            'hasItems' =>
                false,

            'notificationCenterUrl' =>
                null,
        ];
    }
}
