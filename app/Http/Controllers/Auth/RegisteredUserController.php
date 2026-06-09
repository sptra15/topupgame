<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Throwable;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman register.
     */
    public function create(): View
    {
        return view('pages.auth.register', [
            'title' => 'Register - IBAYSTORE',
        ]);
    }

    /**
     * Menyimpan akun user baru.
     *
     * @throws Throwable
     */
    public function store(
        RegisterRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        /**
         * Membuat user dan memasang role dalam satu database transaction.
         *
         * Jika pemberian role gagal, user baru tidak akan tersimpan
         * setengah jadi tanpa role.
         */
        $user = DB::transaction(
            function () use (
                $validated
            ): User {
                /**
                 * Pastikan role customer biasa tersedia.
                 *
                 * Seeder tetap menjadi cara utama membuat role.
                 * findOrCreate hanya menjadi perlindungan tambahan.
                 */
                Role::findOrCreate(
                    'user',
                    'web'
                );

                $user = User::query()
                    ->create([
                        'name' =>
                            trim(
                                (string) $validated['name']
                            ),

                        'email' =>
                            strtolower(
                                trim(
                                    (string) $validated['email']
                                )
                            ),

                        /**
                         * Hash password secara eksplisit agar aman
                         * meskipun cast hashed pada model belum tersedia.
                         */
                        'password' =>
                            Hash::make(
                                (string) $validated['password']
                            ),

                        'status' =>
                            'active',

                        'wallet_balance' =>
                            0,
                    ]);

                /**
                 * User yang mendaftar melalui halaman frontend
                 * selalu memperoleh role customer biasa.
                 */
                $user->assignRole(
                    'user'
                );

                return $user;
            }
        );

        /**
         * Event Registered akan memicu notifikasi verifikasi email
         * jika model User menerapkan MustVerifyEmail.
         */
        event(
            new Registered(
                $user
            )
        );

        /**
         * User otomatis login setelah registrasi.
         */
        Auth::guard('web')
            ->login(
                $user
            );

        /**
         * Membuat session ID baru untuk mencegah session fixation.
         */
        $request
            ->session()
            ->regenerate();

        return redirect()
            ->route(
                'verification.notice'
            )
            ->with(
                'success',
                'Akun berhasil dibuat. Silakan verifikasi email Anda sebelum membuka dashboard.'
            );
    }
}
