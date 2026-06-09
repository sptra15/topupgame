<?php

namespace App\Services;

use App\Models\MemberUpgradeRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Throwable;

class MemberUpgradeService
{
    /**
     * Menyimpan pengajuan upgrade member.
     *
     * @param array<string, mixed> $payload
     *
     * @throws ValidationException
     * @throws Throwable
     */
    public function submit(
        User $user,
        array $payload
    ): MemberUpgradeRequest {
        return DB::transaction(
            function () use (
                $user,
                $payload
            ): MemberUpgradeRequest {
                $user->refresh();

                if ($user->isMemberActive()) {
                    throw ValidationException::withMessages([
                        'membership' =>
                            'Akun Anda sudah memiliki membership aktif.',
                    ]);
                }

                $hasPendingRequest = MemberUpgradeRequest::query()
                    ->where(
                        'user_id',
                        $user->id
                    )
                    ->pending()
                    ->exists();

                if ($hasPendingRequest) {
                    throw ValidationException::withMessages([
                        'membership' =>
                            'Anda masih memiliki pengajuan member yang sedang menunggu review.',
                    ]);
                }

                return MemberUpgradeRequest::query()
                    ->create([
                        'user_id' =>
                            $user->id,

                        'status' =>
                            MemberUpgradeRequest::STATUS_PENDING,

                        'request_note' =>
                            $payload['request_note']
                            ?? null,
                    ]);
            }
        );
    }

    /**
     * Membatalkan pengajuan pending milik user.
     *
     * @throws ValidationException
     * @throws Throwable
     */
    public function cancel(
        MemberUpgradeRequest $memberUpgradeRequest,
        User $user
    ): void {
        DB::transaction(
            function () use (
                $memberUpgradeRequest,
                $user
            ): void {
                $request = MemberUpgradeRequest::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $memberUpgradeRequest->id
                    );

                if (
                    $request->user_id
                    !== $user->id
                ) {
                    abort(
                        403
                    );
                }

                if (
                    $request->status
                    !== MemberUpgradeRequest::STATUS_PENDING
                ) {
                    throw ValidationException::withMessages([
                        'membership' =>
                            'Pengajuan ini sudah tidak dapat dibatalkan.',
                    ]);
                }

                $request->update([
                    'status' =>
                        MemberUpgradeRequest::STATUS_CANCELLED,

                    'reviewed_at' =>
                        now(),
                ]);
            }
        );
    }

    /**
     * Admin menyetujui atau menolak pengajuan member.
     *
     * @param array<string, mixed> $payload
     *
     * @throws ValidationException
     * @throws Throwable
     */
    public function review(
        MemberUpgradeRequest $memberUpgradeRequest,
        User $reviewer,
        array $payload
    ): MemberUpgradeRequest {
        return DB::transaction(
            function () use (
                $memberUpgradeRequest,
                $reviewer,
                $payload
            ): MemberUpgradeRequest {
                $request = MemberUpgradeRequest::query()
                    ->with([
                        'user',
                    ])
                    ->lockForUpdate()
                    ->findOrFail(
                        $memberUpgradeRequest->id
                    );

                if (
                    $request->status
                    !== MemberUpgradeRequest::STATUS_PENDING
                ) {
                    throw ValidationException::withMessages([
                        'membership' =>
                            'Pengajuan ini sudah pernah diproses.',
                    ]);
                }

                $request->update([
                    'status' =>
                        $payload['status'],

                    'reviewed_by' =>
                        $reviewer->id,

                    'reviewer_note' =>
                        $payload['reviewer_note'],

                    'member_expires_at' =>
                        $payload['status']
                            === MemberUpgradeRequest::STATUS_APPROVED
                                ? (
                                    $payload['member_expires_at']
                                    ?? null
                                )
                                : null,

                    'reviewed_at' =>
                        now(),
                ]);

                if (
                    $payload['status']
                    === MemberUpgradeRequest::STATUS_APPROVED
                ) {
                    $this->activateMember(
                        user: $request->user,
                        expiresAt:
                            $payload['member_expires_at']
                            ?? null,
                    );
                }

                return $request->fresh([
                    'user',
                    'reviewer',
                ]);
            }
        );
    }

    /**
     * Mengaktifkan membership dan role member.
     */
    private function activateMember(
        User $user,
        mixed $expiresAt
    ): void {
        /**
         * Pastikan role member tersedia.
         */
        Role::findOrCreate(
            'member',
            'web'
        );

        if (
            $user->hasRole(
                'user'
            )
        ) {
            $user->removeRole(
                'user'
            );
        }

        if (
            ! $user->hasRole(
                'member'
            )
        ) {
            $user->assignRole(
                'member'
            );
        }

        $user->update([
            'membership_status' =>
                'member',

            'member_since' =>
                $user->member_since
                ?? now(),

            'member_expires_at' =>
                $expiresAt,
        ]);
    }
}
