<?php

namespace App\Providers;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\GameRepositoryInterface;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\GameRepository;
use App\Repositories\Eloquent\TransactionRepository;
use App\View\Composers\SuperAdminSidebarBadgeComposer;
use App\View\Composers\SuperAdminTopbarNotificationComposer;
use App\View\Composers\SystemSettingViewComposer;
use App\View\Composers\SuperAdminDashboardNotificationSecurityComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Mendaftarkan dependency repository ke service container.
     */
    public function register(): void
    {
        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class
        );

        $this->app->bind(
            GameRepositoryInterface::class,
            GameRepository::class
        );

        $this->app->bind(
            TransactionRepositoryInterface::class,
            TransactionRepository::class
        );
    }

    /**
     * Bootstrap service aplikasi.
     */
    public function boot(): void
    {
        View::composer(
            '*',
            SystemSettingViewComposer::class
        );

        View::composer(
            'components.sidebar.superadmin-navigation',
            SuperAdminSidebarBadgeComposer::class
        );

        View::composer(
            'components.navbar.superadmin-navbar',
            SuperAdminTopbarNotificationComposer::class
        );

        View::composer(
            'pages.superadmin.dashboard',
            SuperAdminDashboardNotificationSecurityComposer::class
        );
    }
}
