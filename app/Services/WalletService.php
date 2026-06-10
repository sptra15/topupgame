<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

class WalletService
{
    /**
     * Menambahkan saldo wallet customer.
     *
     * @param array<string, mixed>|null $metadata
     *
     * @throws Throwable
     */
    public function credit(
        User $user,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?string $referenceId = null,
        ?array $metadata = null
    ): WalletTransaction {
        return $this->record(
            user:
                $user,

            type:
                WalletTransaction::TYPE_CREDIT,

            amount:
                $amount,

            description:
                $description,

            referenceType:
                $referenceType,

            referenceId:
                $referenceId,

            metadata:
                $metadata,
        );
    }

    /**
     * Mengurangi saldo wallet customer.
     *
     * @param array<string, mixed>|null $metadata
     *
     * @throws Throwable
     */
    public function debit(
        User $user,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?string $referenceId = null,
        ?array $metadata = null
    ): WalletTransaction {
        return $this->record(
            user:
                $user,

            type:
                WalletTransaction::TYPE_DEBIT,

            amount:
                $amount,

            description:
                $description,

            referenceType:
                $referenceType,

            referenceId:
                $referenceId,

            metadata:
                $metadata,
        );
    }

    /**
     * Mencatat perubahan wallet menggunakan database transaction.
     *
     * Saldo user dikunci menggunakan lockForUpdate() agar dua transaksi
     * bersamaan tidak menyebabkan saldo menjadi tidak konsisten.
     *
     * @param array<string, mixed>|null $metadata
     *
     * @throws Throwable
     */
    private function record(
        User $user,
        string $type,
        float $amount,
        string $description,
        ?string $referenceType,
        ?string $referenceId,
        ?array $metadata
    ): WalletTransaction {
        if (
            ! in_array(
                $type,
                [
                    WalletTransaction::TYPE_CREDIT,
                    WalletTransaction::TYPE_DEBIT,
                ],
                true
            )
        ) {
            throw new InvalidArgumentException(
                'Tipe transaksi wallet tidak valid.'
            );
        }

        if (
            $amount
            <=
            0
        ) {
            throw new InvalidArgumentException(
                'Nominal transaksi wallet wajib lebih besar dari nol.'
            );
        }

        return DB::transaction(
            function () use (
                $user,
                $type,
                $amount,
                $description,
                $referenceType,
                $referenceId,
                $metadata
            ): WalletTransaction {
                /** @var User $lockedUser */
                $lockedUser = User::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $user->id
                    );

                $balanceBefore =
                    (float) $lockedUser->wallet_balance;

                $balanceAfter =
                    $type
                    ===
                    WalletTransaction::TYPE_CREDIT
                        ? $balanceBefore
                            + $amount
                        : $balanceBefore
                            - $amount;

                if (
                    $balanceAfter
                    <
                    0
                ) {
                    throw new InvalidArgumentException(
                        'Saldo wallet tidak mencukupi.'
                    );
                }

                $lockedUser->forceFill([
                    'wallet_balance' =>
                        $balanceAfter,
                ])->save();

                return WalletTransaction::query()
                    ->create([
                        'user_id' =>
                            $lockedUser->id,

                        'transaction_type' =>
                            $type,

                        'amount' =>
                            $amount,

                        'balance_before' =>
                            $balanceBefore,

                        'balance_after' =>
                            $balanceAfter,

                        'reference_type' =>
                            $referenceType,

                        'reference_id' =>
                            $referenceId,

                        'description' =>
                            trim(
                                $description
                            ),

                        'metadata' =>
                            $metadata,
                    ]);
            }
        );
    }
}