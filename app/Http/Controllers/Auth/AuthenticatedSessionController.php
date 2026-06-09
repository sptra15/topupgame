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
     * Role yang diizinkan masuk ke dalam sistem.
     *
     * @var array<int, string>
     */
    private const ALLOWED_ROLES = [
        'user',
        'member',
        'admin',
        'super_admin',
    ];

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
    public function store(
        LoginRequest $request
    ): RedirectResponse {
        /**
         * Memeriksa email dan password.
         *
         * Jika kredensial salah, LoginRequest akan mengembalikan
         * pesan error ke halaman login.
         */
        $request->authenticate();

        /**
         * Membuat session ID baru untuk mencegah session fixation.
         */
        $request
            ->session()
            ->regenerate();

        /** @var User|null $user */
        $user = $request->user();

        /**
         * Pengaman tambahan apabila user tidak ditemukan
         * setelah proses autentikasi.
         */
        if (! $user) {
            return $this->logoutAndRedirectToLogin(
                request: $request,
                message: 'Sesi login tidak valid. Silakan login kembali.',
            );
        }

        /**
         * Akun tanpa role tidak boleh memasuki dashboard.
         *
         * Contoh kondisi:
         * - akun dibuat manual tetapi role belum diberikan
         * - role terhapus dari database
         * - proses registrasi belum melakukan assignRole()
         */
        if (
            ! $user->hasAnyRole(
                self::ALLOWED_ROLES
            )
        ) {
            return $this->logoutAndRedirectToLogin(
                request: $request,
                message: 'Akun Anda belum memiliki role. Silakan hubungi administrator.',
            );
        }

        /**
         * Simpan informasi login terakhir hanya jika akun
         * memiliki role yang valid.
         */
        $user
            ->forceFill([
                'last_login_at' =>
                    now(),

                'last_login_ip' =>
                    $request->ip(),
            ])
            ->save();

        /**
         * Seluruh role diarahkan melalui /panel.
         *
         * DashboardRedirectController akan menentukan tujuan:
         * - super_admin → /superadmin/dashboard
         * - admin       → /admin/dashboard
         * - member      → /dashboard
         * - user        → /dashboard
         *
         * Jangan menggunakan redirect()->intended() di sini.
         * Jika intended URL digunakan, akun dapat melewati /panel
         * dan validasi redirect terpusat tidak selalu dijalankan.
         */
        return redirect()
            ->route('panel')
            ->with(
                'success',
                'Login berhasil. Selamat datang kembali, '
                .$user->name
                .'.'
            );
    }

    /**
     * Menghapus session login user.
     */
    public function destroy(
        Request $request
    ): RedirectResponse {
        /**
         * Menghapus autentikasi pada guard web.
         */
        Auth::guard('web')
            ->logout();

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
     * Menghapus sesi user lalu mengarahkannya kembali
     * menuju halaman login.
     */
    private function logoutAndRedirectToLogin(
        Request $request,
        string $message
    ): RedirectResponse {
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
                $message
            );
    }
}
