<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    /**
     * Mengarahkan user ke dashboard sesuai role.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasRole('super_admin')) {
            return redirect()
                ->route('superadmin.dashboard');
        }

        if ($user->hasRole('admin')) {
            return redirect()
                ->route('admin.dashboard');
        }

        return redirect()
            ->route('dashboard.index');
    }
}
