<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    /**
     * Mengarahkan user menuju dashboard utama sesuai role.
     *
     * - super_admin → dashboard super admin
     * - admin       → dashboard admin
     * - member      → dashboard customer
     * - user        → dashboard customer
     * - tanpa role  → logout otomatis
     */
    public function __invoke(
        Request $request
    ): RedirectResponse {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Silakan login terlebih dahulu.'
                );
        }

        if (
            $user->hasRole(
                'super_admin'
            )
        ) {
            return redirect()
                ->route(
                    'superadmin.dashboard'
                );
        }

        if (
            $user->hasRole(
                'admin'
            )
        ) {
            return redirect()
                ->route(
                    'admin.dashboard'
                );
        }

        if (
            $user->hasAnyRole([
                'user',
                'member',
            ])
        ) {
            return redirect()
                ->route(
                    'dashboard.index'
                );
        }

        /**
         * Pengaman kedua apabila user kehilangan role ketika
         * sedang login.
         */
        Auth::guard('web')
            ->logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'error',
                'Akun Anda belum memiliki role. Silakan hubungi administrator.'
            );
    }
}
