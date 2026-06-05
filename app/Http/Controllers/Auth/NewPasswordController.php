<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Menampilkan form untuk membuat password baru.
     */
    public function create(Request $request, string $token): View
    {
        return view('pages.auth.reset-password', [
            'title' => 'Buat Password Baru - IBAYSTORE',
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    /**
     * Menyimpan password baru user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'token' => [
                    'required',
                    'string',
                ],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                ],
                'password' => [
                    'required',
                    'confirmed',
                    PasswordRule::min(8),
                ],
            ],
            [
                'token.required' => 'Token reset password tidak ditemukan.',

                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email belum valid.',
                'email.max' => 'Email maksimal terdiri dari 255 karakter.',

                'password.required' => 'Password baru wajib diisi.',
                'password.confirmed' => 'Konfirmasi password belum sesuai.',
                'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            ]
        );

        $status = Password::reset(
            [
                'email' => strtolower($validated['email']),
                'password' => $validated['password'],
                'password_confirmation' => $request
                    ->string('password_confirmation')
                    ->toString(),
                'token' => $validated['token'],
            ],
            function (User $user, string $password): void {
                /**
                 * Password otomatis di-hash oleh cast model User.
                 */
                $user
                    ->forceFill([
                        'password' => $password,
                    ])
                    ->setRememberToken(
                        Str::random(60)
                    );

                $user->save();

                event(
                    new PasswordReset($user)
                );
            }
        );

        if ($status === Password::PasswordReset) {
            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Password berhasil diperbarui. Silakan login menggunakan password baru.'
                );
        }

        return back()
            ->withInput(
                $request->only('email')
            )
            ->withErrors([
                'email' => $this->statusMessage($status),
            ]);
    }

    /**
     * Mengubah status bawaan Laravel menjadi pesan Indonesia.
     */
    private function statusMessage(string $status): string
    {
        return match ($status) {
            Password::InvalidUser => 'Email tersebut belum terdaftar.',
            Password::InvalidToken => 'Token reset password tidak valid atau sudah kedaluwarsa.',
            Password::ResetThrottled => 'Permintaan reset terlalu sering. Silakan tunggu beberapa saat.',
            default => 'Password belum dapat diperbarui. Silakan coba kembali.',
        };
    }
}
