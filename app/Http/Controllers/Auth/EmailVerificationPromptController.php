<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Menampilkan pemberitahuan bahwa email harus diverifikasi.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()
                ->route('panel');
        }

        return view('pages.auth.verification', [
            'title' => 'Verifikasi Email - IBAYSTORE',
            'user' => $request->user(),
        ]);
    }
}
