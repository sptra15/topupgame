<?php

namespace App\View\Composers;

use App\Services\NotificationSecuritySettingService;
use App\Services\SuperAdminNotificationSecurityAlertService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Throwable;

class SuperAdminDashboardNotificationSecurityComposer
{
    /**
     * Kirim data Notification Security ke dashboard Super Admin.
     */
    public function compose(View $view): void
    {
        $view->with(
            'notificationSecurityQuickCard',
            $this->quickCard()
        );
    }

    /**
     * Data quick card.
     *
     * @return array<string, mixed>
     */
    private function quickCard(): array
    {
        try {
            $user =
                Auth::user();

            if (! $user) {
                return $this->emptyCard();
            }

            if (
                method_exists(
                    $user,
                    'hasRole'
                )
                &&
                ! $user->hasRole(
                    'super_admin'
                )
            ) {
                return $this->emptyCard();
            }

            $settings =
                app(
                    NotificationSecuritySettingService::class
                )
                    ->all();

            $alerts =
                app(
                    SuperAdminNotificationSecurityAlertService::class
                )
                    ->summary();

            return [
                'enabled' =>
                    (bool) (
                        $settings[
                            'enabled'
                        ]
                        ??
                        true
                    ),

                'status_label' =>
                    (
                        $settings[
                            'enabled'
                        ]
                        ??
                        true
                    )
                        ? 'Active'
                        : 'Disabled',

                'statusLabel' =>
                    (
                        $settings[
                            'enabled'
                        ]
                        ??
                        true
                    )
                        ? 'Active'
                        : 'Disabled',

                'total_alerts' =>
                    (int) (
                        $alerts[
                            'total'
                        ]
                        ??
                        0
                    ),

                'totalAlerts' =>
                    (int) (
                        $alerts[
                            'total'
                        ]
                        ??
                        0
                    ),

                'critical' =>
                    (int) (
                        $alerts[
                            'critical'
                        ]
                        ??
                        0
                    ),

                'warning' =>
                    (int) (
                        $alerts[
                            'warning'
                        ]
                        ??
                        0
                    ),

                'info' =>
                    (int) (
                        $alerts[
                            'info'
                        ]
                        ??
                        0
                    ),

                'has_alerts' =>
                    (bool) (
                        $alerts[
                            'has_alerts'
                        ]
                        ??
                        false
                    ),

                'hasAlerts' =>
                    (bool) (
                        $alerts[
                            'hasAlerts'
                        ]
                        ??
                        false
                    ),

                'items' =>
                    $alerts[
                        'items'
                    ]
                    ??
                    [],

                'settings' =>
                    $settings,

                'urls' =>
                    [
                        'notification_center' =>
                            $this->routeUrl(
                                name:
                                    'superadmin.notification-center.index'
                            ),

                        'activity_logs' =>
                            $this->routeUrl(
                                name:
                                    'superadmin.notification-center.logs.index'
                            ),

                        'resolved_alerts' =>
                            $this->routeUrl(
                                name:
                                    'superadmin.notification-center.security-alerts.resolved.index'
                            ),

                        'settings' =>
                            $this->routeUrl(
                                name:
                                    'superadmin.system-settings.index',
                                parameters: [
                                    'group' =>
                                        'notification_security',
                                ]
                            ),
                    ],
            ];
        } catch (Throwable) {
            return $this->emptyCard();
        }
    }

    /**
     * Empty fallback.
     *
     * @return array<string, mixed>
     */
    private function emptyCard(): array
    {
        return [
            'enabled' =>
                false,

            'status_label' =>
                'Unavailable',

            'statusLabel' =>
                'Unavailable',

            'total_alerts' =>
                0,

            'totalAlerts' =>
                0,

            'critical' =>
                0,

            'warning' =>
                0,

            'info' =>
                0,

            'has_alerts' =>
                false,

            'hasAlerts' =>
                false,

            'items' =>
                [],

            'settings' =>
                [
                    'enabled' =>
                        false,

                    'window_hours' =>
                        24,

                    'bulk_high_impact_threshold' =>
                        20,

                    'bulk_critical_threshold' =>
                        50,

                    'export_spike_threshold' =>
                        3,

                    'bulk_action_spike_threshold' =>
                        5,

                    'resolved_cleanup_days' =>
                        180,
                ],

            'urls' =>
                [
                    'notification_center' =>
                        null,

                    'activity_logs' =>
                        null,

                    'resolved_alerts' =>
                        null,

                    'settings' =>
                        null,
                ],
        ];
    }

    /**
     * Generate URL jika route tersedia.
     */
    private function routeUrl(
        string $name,
        mixed $parameters = []
    ): ?string {
        if (! Route::has($name)) {
            return null;
        }

        return route(
            $name,
            $parameters
        );
    }
}
