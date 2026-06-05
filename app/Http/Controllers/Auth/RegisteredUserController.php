<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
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
    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'password' => $validated['password'],
                'status' => 'active',
                'wallet_balance' => 0,
            ]);

            /**
             * User yang mendaftar melalui frontend otomatis
             * memperoleh role customer biasa.
             */
            $user->assignRole('user');

            return $user;
        });

        /**
         * Event Registered memicu pengiriman notification
         * verifikasi email karena model User menerapkan MustVerifyEmail.
         */
        event(
            new Registered($user)
        );

        Auth::login($user);

        $request
            ->session()
            ->regenerate();

        return redirect()
            ->route('verification.notice')
            ->with(
                'success',
                'Akun berhasil dibuat. Silakan verifikasi email Anda sebelum membuka dashboard.'
            );
    }
}
