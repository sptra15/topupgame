<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\WalletDepositController as AdminWalletDepositController;
use App\Http\Controllers\Dashboard\WalletDepositController as CustomerWalletDepositController;
use App\Http\Controllers\Webhooks\MidtransWalletDepositWebhookController;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class WalletDepositRouteRegressionTest extends TestCase
{
    /**
     * Memastikan halaman monitoring deposit wallet pada panel admin
     * tidak kembali salah menunjuk ke controller dashboard customer.
     */
    public function test_admin_wallet_deposit_index_route_uses_admin_controller(): void
    {
        $route = $this->routeByName(
            'admin.wallet-deposits.index'
        );

        self::assertSame(
            'admin/wallet-deposits',
            $route->uri()
        );

        self::assertContains(
            'GET',
            $route->methods()
        );

        self::assertSame(
            AdminWalletDepositController::class.'@index',
            $route->getActionName()
        );
    }

    /**
     * Memastikan customer tetap menggunakan controller dashboard
     * ketika membuat invoice deposit wallet.
     */
    public function test_customer_wallet_deposit_store_route_uses_dashboard_controller(): void
    {
        $route = $this->routeByName(
            'dashboard.wallet.deposits.store'
        );

        self::assertSame(
            'dashboard/wallet/deposits',
            $route->uri()
        );

        self::assertContains(
            'POST',
            $route->methods()
        );

        self::assertSame(
            CustomerWalletDepositController::class.'@store',
            $route->getActionName()
        );
    }

    /**
     * Memastikan detail invoice deposit wallet customer tetap memakai
     * controller dashboard customer.
     */
    public function test_customer_wallet_deposit_show_route_uses_dashboard_controller(): void
    {
        $route = $this->routeByName(
            'dashboard.wallet.deposits.show'
        );

        self::assertSame(
            'dashboard/wallet/deposits/{walletDeposit}',
            $route->uri()
        );

        self::assertContains(
            'GET',
            $route->methods()
        );

        self::assertSame(
            CustomerWalletDepositController::class.'@show',
            $route->getActionName()
        );
    }

    /**
     * Memastikan endpoint webhook deposit wallet tetap tersedia dan
     * menunjuk ke invokable controller webhook Midtrans.
     */
    public function test_midtrans_wallet_deposit_webhook_route_uses_webhook_controller(): void
    {
        $route = $this->routeByName(
            'webhooks.midtrans.wallet-deposit'
        );

        self::assertSame(
            'webhooks/midtrans/wallet-deposit',
            $route->uri()
        );

        self::assertContains(
            'POST',
            $route->methods()
        );

        self::assertSame(
            MidtransWalletDepositWebhookController::class,
            $route->getActionName()
        );
    }

    /**
     * Mengambil route berdasarkan nama dan memberikan pesan error yang
     * jelas apabila route tidak ditemukan.
     */
    private function routeByName(
        string $name
    ): RoutingRoute {
        $route = Route::getRoutes()
            ->getByName(
                $name
            );

        self::assertInstanceOf(
            RoutingRoute::class,
            $route,
            'Route ['.$name.'] tidak ditemukan.'
        );

        return $route;
    }
}
