<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdminNotificationSecurityAlertState;
use App\Services\SuperAdminSidebarBadgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SuperAdminNotificationSecurityAlertController extends Controller
{
    /**
     * Tandai security alert sebagai resolved.
     */
    public function resolve(Request $request): RedirectResponse
    {
        $validated =
            $request->validate([
                'alert_id' =>
                    [
                        'required',
                        'string',
                        'max:190',
                    ],

                'admin_note' =>
                    [
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                'alert_title' =>
                    [
                        'nullable',
                        'string',
                        'max:255',
                    ],

                'alert_severity' =>
                    [
                        'nullable',
                        'string',
                        'max:40',
                    ],
            ]);

        if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
            return back()
                ->with(
                    'error',
                    'Tabel security alert state belum tersedia. Jalankan migration terlebih dahulu.'
                );
        }

        $userId =
            Auth::id();

        if (! $userId) {
            abort(
                403
            );
        }

        try {
            $state =
                SuperAdminNotificationSecurityAlertState::query()
                    ->firstOrCreate(
                        [
                            'alert_id' =>
                                $validated[
                                    'alert_id'
                                ],
                        ],
                        [
                            'is_resolved' =>
                                false,

                            'metadata_json' =>
                                [],
                        ]
                    );

            $state->resolve(
                userId:
                    $userId,
                adminNote:
                    $validated[
                        'admin_note'
                    ]
                    ??
                    null,
                metadata: [
                    'alert_title' =>
                        $validated[
                            'alert_title'
                        ]
                        ??
                        null,

                    'alert_severity' =>
                        $validated[
                            'alert_severity'
                        ]
                        ??
                        null,

                    'resolved_ip' =>
                        $request->ip(),

                    'resolved_user_agent' =>
                        Str::limit(
                            (string) $request->userAgent(),
                            1000,
                            ''
                        ),
                ]
            );

            $this->clearSidebarBadgeCache();

            return back()
                ->with(
                    'success',
                    'Security alert berhasil ditandai resolved.'
                );
        } catch (Throwable $exception) {
            report(
                $exception
            );

            return back()
                ->with(
                    'error',
                    'Security alert gagal di-resolve: '.$exception->getMessage()
                );
        }
    }

    /**
     * Buka ulang security alert resolved.
     */
    public function reopen(Request $request): RedirectResponse
    {
        $validated =
            $request->validate([
                'alert_id' =>
                    [
                        'required',
                        'string',
                        'max:190',
                    ],
            ]);

        if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
            return back()
                ->with(
                    'error',
                    'Tabel security alert state belum tersedia.'
                );
        }

        try {
            $state =
                SuperAdminNotificationSecurityAlertState::query()
                    ->where(
                        'alert_id',
                        $validated[
                            'alert_id'
                        ]
                    )
                    ->first();

            if (! $state) {
                return back()
                    ->with(
                        'error',
                        'Security alert state tidak ditemukan.'
                    );
            }

            $state->reopen();

            $this->clearSidebarBadgeCache();

            return back()
                ->with(
                    'success',
                    'Security alert berhasil dibuka ulang.'
                );
        } catch (Throwable $exception) {
            report(
                $exception
            );

            return back()
                ->with(
                    'error',
                    'Security alert gagal dibuka ulang: '.$exception->getMessage()
                );
        }
    }

    /**
     * Bersihkan cache badge sidebar.
     */
    private function clearSidebarBadgeCache(): void
    {
        try {
            app(
                SuperAdminSidebarBadgeService::class
            )
                ->clearCurrentUserCache();
        } catch (Throwable) {
            //
        }
    }
}
