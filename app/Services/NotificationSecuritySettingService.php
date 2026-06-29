<?php

namespace App\Services;

use App\Support\SystemSettingManager;
use Throwable;

class NotificationSecuritySettingService
{
    /**
     * Default setting security alert.
     *
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        return [
            'enabled' =>
                true,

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
        ];
    }

    /**
     * Apakah Notification Security Alert aktif.
     */
    public function enabled(): bool
    {
        return $this->bool(
            key:
                'notification_security_alert_enabled',
            default:
                true
        );
    }

    /**
     * Window deteksi security alert dalam jam.
     */
    public function windowHours(): int
    {
        return $this->int(
            key:
                'notification_security_window_hours',
            default:
                24,
            min:
                1,
            max:
                720
        );
    }

    /**
     * Threshold bulk action mulai warning.
     */
    public function bulkHighImpactThreshold(): int
    {
        return $this->int(
            key:
                'notification_security_bulk_high_impact_threshold',
            default:
                20,
            min:
                1,
            max:
                9999
        );
    }

    /**
     * Threshold bulk dismiss menjadi critical.
     */
    public function bulkCriticalThreshold(): int
    {
        $highImpact =
            $this->bulkHighImpactThreshold();

        return max(
            $highImpact,
            $this->int(
                key:
                    'notification_security_bulk_critical_threshold',
                default:
                    50,
                min:
                    1,
                max:
                    9999
            )
        );
    }

    /**
     * Threshold export CSV terlalu sering.
     */
    public function exportSpikeThreshold(): int
    {
        return $this->int(
            key:
                'notification_security_export_spike_threshold',
            default:
                3,
            min:
                1,
            max:
                999
        );
    }

    /**
     * Threshold banyak bulk action dalam window.
     */
    public function bulkActionSpikeThreshold(): int
    {
        return $this->int(
            key:
                'notification_security_bulk_action_spike_threshold',
            default:
                5,
            min:
                1,
            max:
                999
        );
    }

    /**
     * Umur resolved alert sebelum cleanup.
     */
    public function resolvedCleanupDays(): int
    {
        return $this->int(
            key:
                'notification_security_resolved_cleanup_days',
            default:
                180,
            min:
                1,
            max:
                3650
        );
    }

    /**
     * Semua setting dalam array.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return [
            'enabled' =>
                $this->enabled(),

            'window_hours' =>
                $this->windowHours(),

            'bulk_high_impact_threshold' =>
                $this->bulkHighImpactThreshold(),

            'bulk_critical_threshold' =>
                $this->bulkCriticalThreshold(),

            'export_spike_threshold' =>
                $this->exportSpikeThreshold(),

            'bulk_action_spike_threshold' =>
                $this->bulkActionSpikeThreshold(),

            'resolved_cleanup_days' =>
                $this->resolvedCleanupDays(),
        ];
    }

    /**
     * Ambil boolean dari System Settings.
     */
    private function bool(
        string $key,
        bool $default
    ): bool {
        try {
            return app(
                SystemSettingManager::class
            )
                ->bool(
                    key:
                        $key,
                    default:
                        $default
                );
        } catch (Throwable) {
            return $default;
        }
    }

    /**
     * Ambil integer dari System Settings.
     */
    private function int(
        string $key,
        int $default,
        int $min,
        int $max
    ): int {
        try {
            $value =
                app(
                    SystemSettingManager::class
                )
                    ->number(
                        key:
                            $key,
                        default:
                            $default
                    );

            $value =
                (int) $value;

            if ($value < $min) {
                return $min;
            }

            if ($value > $max) {
                return $max;
            }

            return $value;
        } catch (Throwable) {
            return $default;
        }
    }
}
