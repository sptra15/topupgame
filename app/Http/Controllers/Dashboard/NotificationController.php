<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi milik user login.
     */
    public function index(
        Request $request
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        $validated = $request->validate([
            'status' => [
                'nullable',
                'string',
                Rule::in([
                    'all',
                    'unread',
                    'read',
                ]),
            ],
        ]);

        $selectedStatus = (string) (
            $validated['status']
            ?? 'all'
        );

        $notificationQuery =
            $user->notifications();

        if (
            $selectedStatus
            ===
            'unread'
        ) {
            $notificationQuery->whereNull(
                'read_at'
            );
        }

        if (
            $selectedStatus
            ===
            'read'
        ) {
            $notificationQuery->whereNotNull(
                'read_at'
            );
        }

        $notifications = $notificationQuery
            ->latest(
                'created_at'
            )
            ->paginate(
                12
            )
            ->withQueryString();

        $summary = [
            'all' =>
                $user
                    ->notifications()
                    ->count(),

            'unread' =>
                $user
                    ->unreadNotifications()
                    ->count(),

            'read' =>
                $user
                    ->readNotifications()
                    ->count(),
        ];

        return view(
            'pages.dashboard.notifications',
            [
                'title' =>
                    'Notifikasi - IBAYSTORE',

                'user' =>
                    $user,

                'notifications' =>
                    $notifications,

                'summary' =>
                    $summary,

                'selectedStatus' =>
                    $selectedStatus,
            ]
        );
    }

    /**
     * Menandai satu notifikasi sebagai telah dibaca.
     */
    public function markAsRead(
        Request $request,
        string $notification
    ): RedirectResponse {
        $databaseNotification =
            $this->findUserNotification(
                request:
                    $request,

                notificationId:
                    $notification,
            );

        if (
            $databaseNotification->unread()
        ) {
            $databaseNotification
                ->markAsRead();
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sebagai telah dibaca.'
        );
    }

    /**
     * Menandai seluruh notifikasi user sebagai telah dibaca.
     */
    public function markAllAsRead(
        Request $request
    ): RedirectResponse {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        $user
            ->unreadNotifications
            ->markAsRead();

        return back()->with(
            'success',
            'Seluruh notifikasi berhasil ditandai sebagai telah dibaca.'
        );
    }

    /**
     * Menghapus notifikasi milik user login.
     */
    public function destroy(
        Request $request,
        string $notification
    ): RedirectResponse {
        $databaseNotification =
            $this->findUserNotification(
                request:
                    $request,

                notificationId:
                    $notification,
            );

        $databaseNotification
            ->delete();

        return back()->with(
            'success',
            'Notifikasi berhasil dihapus.'
        );
    }

    /**
     * Mengambil notifikasi hanya jika dimiliki user login.
     *
     * Penggunaan 404 mencegah kebocoran informasi notifikasi user lain.
     */
    private function findUserNotification(
        Request $request,
        string $notificationId
    ): DatabaseNotification {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        /** @var DatabaseNotification $notification */
        $notification = $user
            ->notifications()
            ->findOrFail(
                $notificationId
            );

        return $notification;
    }
}