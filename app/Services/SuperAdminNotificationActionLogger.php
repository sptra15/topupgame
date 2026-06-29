<?php

namespace App\Services;

use App\Models\SuperAdminNotificationActionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SuperAdminNotificationActionLogger
{
    /**
     * Simpan log action Notification Center.
     */
    public function log(
        string $action,
        ?string $notificationId = null,
        ?array $notification = null,
        int $totalAffected = 1,
        array $filters = [],
        array $metadata = []
    ): void {
        try {
            if (! Schema::hasTable('super_admin_notification_action_logs')) {
                return;
            }

            SuperAdminNotificationActionLog::query()
                ->create([
                    'user_id' =>
                        Auth::id(),

                    'action' =>
                        $action,

                    'notification_id' =>
                        $notificationId,

                    'notification_title' =>
                        $notification['title']
                        ??
                        null,

                    'notification_type' =>
                        $notification['type']
                        ??
                        null,

                    'notification_source' =>
                        $notification['source']
                        ??
                        null,

                    'severity' =>
                        $notification['severity']
                        ??
                        null,

                    'total_affected' =>
                        max(
                            0,
                            $totalAffected
                        ),

                    'filters_json' =>
                        $filters,

                    'metadata_json' =>
                        array_merge(
                            [
                                'notification_message' =>
                                    $notification['message']
                                    ??
                                    null,

                                'notification_action_label' =>
                                    $notification['actionLabel']
                                    ??
                                    null,

                                'notification_url' =>
                                    $notification['url']
                                    ??
                                    null,
                            ],
                            $metadata
                        ),

                    'ip_address' =>
                        Request::ip(),

                    'user_agent' =>
                        Str::limit(
                            (string) Request::userAgent(),
                            1000,
                            ''
                        ),
                ]);
        } catch (Throwable $exception) {
            report(
                $exception
            );
        }
    }
}