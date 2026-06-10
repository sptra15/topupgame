<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SystemMessageNotification extends Notification
{
    use Queueable;

    /**
     * Menyimpan data notifikasi reusable.
     */
    public function __construct(
        private readonly string $title,
        private readonly string $message,
        private readonly string $notificationType = 'info',
        private readonly ?string $actionUrl = null,
        private readonly ?string $actionLabel = null,
        private readonly ?string $icon = null,
    ) {
    }

    /**
     * Simpan notifikasi ke database.
     *
     * Email belum dikirim agar development lokal tidak bergantung
     * pada konfigurasi mail server.
     *
     * @return array<int, string>
     */
    public function via(
        object $notifiable
    ): array {
        return [
            'database',
        ];
    }

    /**
     * Payload database notifications.
     *
     * @return array<string, string|null>
     */
    public function toDatabase(
        object $notifiable
    ): array {
        return [
            'title' =>
                $this->title,

            'message' =>
                $this->message,

            'notification_type' =>
                $this->notificationType,

            'action_url' =>
                $this->actionUrl,

            'action_label' =>
                $this->actionLabel,

            'icon' =>
                $this->icon,
        ];
    }
}