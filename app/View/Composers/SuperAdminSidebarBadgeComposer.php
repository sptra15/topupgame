<?php

namespace App\View\Composers;

use App\Services\SuperAdminSidebarBadgeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class SuperAdminSidebarBadgeComposer
{
    /**
     * Inject badge count ke sidebar Super Admin.
     */
    public function compose(View $view): void
    {
        $view->with(
            'superadminSidebarBadges',
            $this->badges()
        );
    }

    /**
     * Ambil badge dengan aman.
     *
     * @return array<string, array<string, mixed>>
     */
    private function badges(): array
    {
        try {
            $user =
                Auth::user();

            if (! $user) {
                return [];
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
                return [];
            }

            return app(
                SuperAdminSidebarBadgeService::class
            )
                ->badges();
        } catch (Throwable) {
            return [];
        }
    }
}