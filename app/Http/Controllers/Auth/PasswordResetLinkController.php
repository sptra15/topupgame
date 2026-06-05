<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Menampilkan form permintaan reset password.
     */
    public function create(): View
    {
        return view('pages.auth.forgot-password', [
            'title' => 'Lupa Password - IBAYSTORE',
        ]);
    }

    /**
     * Mengirimkan link reset password ke email user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'email' => [
                    'required',
                    'email',
                    'max:255',
                ],
            ],
            [
                'email.required' => 'Email akun wajib diisi.',
                'email.email' => 'Format email belum valid.',
                'email.max' => 'Email maksimal terdiri dari 255 karakter.',
            ]
        );

        $status = Password::sendResetLink([
            'email' => strtolower($validated['email']),
        ]);

        if ($status === Password::ResetLinkSent) {
            return back()->with(
                'success',
                'Link reset password berhasil dibuat. Silakan periksa email atau file log aplikasi.'
            );
        }

        return back()
            ->withInput([
                'email' => $validated['email'],
            ])
            ->withErrors([
                'email' => $this->statusMessage($status),
            ]);
    }

    /**
     * Mengubah status bawaan Laravel menjadi pesan berbahasa Indonesia.
     */
    private function statusMessage(string $status): string
    {
        return match ($status) {
            Password::InvalidUser => 'Email tersebut belum terdaftar.',
            Password::ResetThrottled => 'Permintaan reset terlalu sering. Silakan tunggu beberapa saat.',
            default => 'Link reset password belum dapat dikirim. Silakan coba kembali.',
        };
    }
}
