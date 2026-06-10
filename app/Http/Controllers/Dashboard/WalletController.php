<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WalletController extends Controller
{
    /**
     * Menampilkan saldo dan histori mutasi wallet customer.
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
            'q' => [
                'nullable',
                'string',
                'max:100',
            ],

            'type' => [
                'nullable',
                'string',
                Rule::in([
                    'all',
                    WalletTransaction::TYPE_CREDIT,
                    WalletTransaction::TYPE_DEBIT,
                ]),
            ],
        ]);

        $keyword = trim(
            (string) (
                $validated['q']
                ?? ''
            )
        );

        $selectedType = (string) (
            $validated['type']
            ?? 'all'
        );

        $baseQuery = WalletTransaction::query()
            ->where(
                'user_id',
                $user->id
            );

        $walletQuery = WalletTransaction::query()
            ->where(
                'user_id',
                $user->id
            );

        if (
            $keyword
            !==
            ''
        ) {
            $walletQuery->where(
                function (
                    $query
                ) use (
                    $keyword
                ): void {
                    $query
                        ->where(
                            'description',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'reference_id',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'reference_type',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        );
                }
            );
        }

        if (
            $selectedType
            !==
            'all'
        ) {
            $walletQuery->where(
                'transaction_type',
                $selectedType
            );
        }

        $walletTransactions = $walletQuery
            ->latest(
                'id'
            )
            ->paginate(
                10
            )
            ->withQueryString();

        $statistics = [
            'current_balance' =>
                (float) $user->wallet_balance,

            'total_credit' =>
                (float) (clone $baseQuery)
                    ->credit()
                    ->sum(
                        'amount'
                    ),

            'total_debit' =>
                (float) (clone $baseQuery)
                    ->debit()
                    ->sum(
                        'amount'
                    ),

            'transaction_count' =>
                (clone $baseQuery)
                    ->count(),
        ];

        return view(
            'pages.dashboard.wallet',
            [
                'title' =>
                    'Wallet Saya - IBAYSTORE',

                'user' =>
                    $user,

                'walletTransactions' =>
                    $walletTransactions,

                'statistics' =>
                    $statistics,

                'keyword' =>
                    $keyword,

                'selectedType' =>
                    $selectedType,
            ]
        );
    }
}