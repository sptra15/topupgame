<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateSettingsRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Menampilkan preferensi akun.
     */
    public function show(
        Request $request
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        return view(
            'pages.dashboard.settings',
            [
                'title' =>
                    'Account Settings - IBAYSTORE',

                'user' =>
                    $user,

                'notificationPreferences' =>
                    $user
                        ->notificationPreferences(),

                'securityPreferences' =>
                    $user
                        ->securityPreferences(),
            ]
        );
    }

    /**
     * Menyimpan preferensi akun.
     *
     * Nilai sudah disimpan ke database.
     *
     * Pengiriman email notifikasi transaksi dan pengecekan wallet
     * berdasarkan preferensi akan dihubungkan pada tahap backend
     * notifikasi dan wallet.
     */
    public function update(
        UpdateSettingsRequest $request
    ): RedirectResponse {
        /** @var User $user */
        $user = $request->user();

        $validated =
            $request->validated();

        $user->forceFill([
            'notification_preferences' => [
                'email_transaction_updates' =>
                    (bool) $validated[
                        'email_transaction_updates'
                    ],

                'promo_and_voucher' =>
                    (bool) $validated[
                        'promo_and_voucher'
                    ],

                'membership_updates' =>
                    (bool) $validated[
                        'membership_updates'
                    ],
            ],

            'security_preferences' => [
                'login_notification' =>
                    (bool) $validated[
                        'login_notification'
                    ],

                'wallet_email_verification' =>
                    (bool) $validated[
                        'wallet_email_verification'
                    ],
            ],
        ])->save();

        return redirect()
            ->route(
                'dashboard.settings'
            )
            ->with(
                'success',
                'Preferensi akun berhasil disimpan.'
            );
    }

    /**
     * Mengembalikan preferensi akun ke nilai default.
     */
    public function reset(
        Request $request
    ): RedirectResponse {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        $user->forceFill([
            'notification_preferences' =>
                User::DEFAULT_NOTIFICATION_PREFERENCES,

            'security_preferences' =>
                User::DEFAULT_SECURITY_PREFERENCES,
        ])->save();

        return redirect()
            ->route(
                'dashboard.settings'
            )
            ->with(
                'success',
                'Preferensi akun berhasil dikembalikan ke pengaturan awal.'
            );
    }
}