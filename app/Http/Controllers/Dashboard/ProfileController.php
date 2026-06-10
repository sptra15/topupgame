<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\LogoutOtherDevicesRequest;
use App\Http\Requests\Dashboard\UpdateAvatarRequest;
use App\Http\Requests\Dashboard\UpdatePasswordRequest;
use App\Http\Requests\Dashboard\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profile customer.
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

        $usesDatabaseSessions =
            config(
                'session.driver'
            )
            ===
            'database';

        $activeSessionCount =
            $usesDatabaseSessions
                ? DB::table(
                    (string) config(
                        'session.table',
                        'sessions'
                    )
                )
                    ->where(
                        'user_id',
                        $user->id
                    )
                    ->count()
                : null;

        $otherSessionCount =
            $activeSessionCount
            !==
            null
                ? max(
                    $activeSessionCount
                    - 1,
                    0
                )
                : null;

        return view(
            'pages.dashboard.profile',
            [
                'title' =>
                    'Profile Saya - IBAYSTORE',

                'user' =>
                    $user,

                'usesDatabaseSessions' =>
                    $usesDatabaseSessions,

                'activeSessionCount' =>
                    $activeSessionCount,

                'otherSessionCount' =>
                    $otherSessionCount,
            ]
        );
    }

    /**
     * Memperbarui nama dan email user.
     *
     * Jika email berubah:
     * - email_verified_at dikosongkan
     * - email verifikasi dikirim ulang
     * - akses route yang memakai verified middleware akan meminta
     *   verifikasi ulang
     */
    public function updateProfile(
        UpdateProfileRequest $request
    ): RedirectResponse {
        /** @var User $user */
        $user = $request->user();

        $validated =
            $request->validated();

        $normalizedEmail =
            strtolower(
                trim(
                    (string) $validated[
                        'email'
                    ]
                )
            );

        $emailChanged =
            strtolower(
                (string) $user->email
            )
            !==
            $normalizedEmail;

        $user->forceFill([
            'name' =>
                trim(
                    (string) $validated[
                        'name'
                    ]
                ),

            'email' =>
                $normalizedEmail,

            'email_verified_at' =>
                $emailChanged
                    ? null
                    : $user->email_verified_at,
        ])->save();

        if ($emailChanged) {
            try {
                $user
                    ->sendEmailVerificationNotification();
            } catch (
                Throwable $exception
            ) {
                report(
                    $exception
                );

                return redirect()
                    ->route(
                        'dashboard.profile'
                    )
                    ->with(
                        'warning',
                        'Profile berhasil diperbarui, tetapi email verifikasi belum dapat dikirim. Periksa konfigurasi mail lalu kirim ulang verifikasi.'
                    );
            }

            return redirect()
                ->route(
                    'verification.notice'
                )
                ->with(
                    'success',
                    'Email berhasil diperbarui. Silakan verifikasi alamat email baru Anda.'
                );
        }

        return redirect()
            ->route(
                'dashboard.profile'
            )
            ->with(
                'success',
                'Informasi profile berhasil diperbarui.'
            );
    }

    /**
     * Mengunggah avatar baru.
     */
    public function updateAvatar(
        UpdateAvatarRequest $request
    ): RedirectResponse {
        /** @var User $user */
        $user = $request->user();

        $avatarFile =
            $request->file(
                'avatar'
            );

        abort_unless(
            $avatarFile,
            422
        );

        $newAvatarPath =
            $avatarFile->store(
                'avatars',
                'public'
            );

        if (
            filled(
                $user->avatar
            )
        ) {
            Storage::disk(
                'public'
            )
                ->delete(
                    $user->avatar
                );
        }

        $user->forceFill([
            'avatar' =>
                $newAvatarPath,
        ])->save();

        return redirect()
            ->route(
                'dashboard.profile'
            )
            ->with(
                'success',
                'Avatar berhasil diperbarui.'
            );
    }

    /**
     * Menghapus avatar user.
     */
    public function destroyAvatar(
        Request $request
    ): RedirectResponse {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        if (
            filled(
                $user->avatar
            )
        ) {
            Storage::disk(
                'public'
            )
                ->delete(
                    $user->avatar
                );

            $user->forceFill([
                'avatar' =>
                    null,
            ])->save();
        }

        return redirect()
            ->route(
                'dashboard.profile'
            )
            ->with(
                'success',
                'Avatar berhasil dihapus.'
            );
    }

    /**
     * Memperbarui password user.
     *
     * Sesi pada perangkat lain langsung dihapus dari tabel sessions
     * apabila aplikasi memakai SESSION_DRIVER=database.
     */
    public function updatePassword(
        UpdatePasswordRequest $request
    ): RedirectResponse {
        /** @var User $user */
        $user = $request->user();

        $validated =
            $request->validated();

        $user->forceFill([
            'password' =>
                Hash::make(
                    (string) $validated[
                        'password'
                    ]
                ),
        ])->save();

        $this->deleteOtherDatabaseSessions(
            request:
                $request,

            user:
                $user,
        );

        $request
            ->session()
            ->regenerate();

        return redirect()
            ->route(
                'dashboard.profile'
            )
            ->with(
                'success',
                'Password berhasil diperbarui. Sesi pada perangkat lain telah dikeluarkan.'
            );
    }

    /**
     * Mengeluarkan seluruh perangkat lain tanpa mengubah password.
     */
    public function logoutOtherDevices(
        LogoutOtherDevicesRequest $request
    ): RedirectResponse {
        /** @var User $user */
        $user = $request->user();

        $validated =
            $request->validated();

        Auth::logoutOtherDevices(
            (string) $validated[
                'current_password'
            ]
        );

        $this->deleteOtherDatabaseSessions(
            request:
                $request,

            user:
                $user,
        );

        return redirect()
            ->route(
                'dashboard.profile'
            )
            ->with(
                'success',
                'Seluruh sesi pada perangkat lain berhasil dikeluarkan.'
            );
    }

    /**
     * Menghapus sesi perangkat lain dari tabel sessions.
     *
     * Method ini menjadi pengaman tambahan agar sesi lain langsung
     * terhapus ketika SESSION_DRIVER menggunakan database.
     */
    private function deleteOtherDatabaseSessions(
        Request $request,
        User $user
    ): void {
        if (
            config(
                'session.driver'
            )
            !==
            'database'
        ) {
            return;
        }

        DB::table(
            (string) config(
                'session.table',
                'sessions'
            )
        )
            ->where(
                'user_id',
                $user->id
            )
            ->where(
                'id',
                '!=',
                $request
                    ->session()
                    ->getId()
            )
            ->delete();
    }
}