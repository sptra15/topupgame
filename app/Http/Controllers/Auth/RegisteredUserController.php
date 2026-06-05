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
            'title' => 'Register - TopUp Game',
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
             * Seluruh user yang mendaftar melalui frontend
             * otomatis memperoleh role user.
             */
            $user->assignRole('user');

            return $user;
        });

        /**
         * Event ini disiapkan agar fitur email verification
         * dapat diaktifkan pada tahap berikutnya.
         */
        event(
            new Registered($user)
        );

        Auth::login($user);

        $request
            ->session()
            ->regenerate();

        return redirect()
            ->route('dashboard.index')
            ->with(
                'success',
                'Akun berhasil dibuat. Selamat datang, '.$user->name.'.'
            );
    }
}
