<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Mengirim ulang link verifikasi email.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()
                ->route('panel');
        }

        $request
            ->user()
            ->sendEmailVerificationNotification();

        return back()->with(
            'success',
            'Link verifikasi email berhasil dikirim ulang. Silakan periksa email atau file log aplikasi.'
        );
    }
}
