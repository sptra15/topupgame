<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('pages.auth.login', [
            'title' => 'Login - TopUp Game',
        ]);
    }

    /**
     * Memproses login user.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        /**
         * Membuat session ID baru setelah login berhasil.
         */
        $request
            ->session()
            ->regenerate();

        /** @var User $user */
        $user = $request->user();

        /**
         * Simpan informasi login terakhir.
         */
        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        return redirect()
            ->intended(
                $this->redirectPath($user)
            )
            ->with(
                'success',
                'Login berhasil. Selamat datang kembali, '.$user->name.'.'
            );
    }

    /**
     * Menghapus session login user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        /**
         * Menghapus autentikasi user pada guard web.
         */
        Auth::guard('web')->logout();

        /**
         * Menghapus session lama.
         */
        $request
            ->session()
            ->invalidate();

        /**
         * Membuat token CSRF baru.
         */
        $request
            ->session()
            ->regenerateToken();

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Anda berhasil logout dari akun.'
            );
    }

    /**
     * Menentukan halaman tujuan setelah login berdasarkan role.
     */
    private function redirectPath(User $user): string
    {
        if ($user->hasRole('super_admin')) {
            return route('superadmin.dashboard');
        }

        if ($user->hasRole('admin')) {
            return route('admin.dashboard');
        }

        return route('dashboard.index');
    }
}
