<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UpdateCustomerStatusRequest;
use App\Models\CustomerActivityLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SuperAdminCustomerController extends Controller
{
    /**
     * Role customer yang boleh tampil di menu Customers.
     *
     * Admin, Super Admin, dan custom role panel tidak ditampilkan di sini.
     *
     * @var array<int, string>
     */
    private const CUSTOMER_ROLES = [
        'user',
        'member',
    ];

    /**
     * Status transaksi yang dihitung sebagai spending customer.
     *
     * @var array<int, string>
     */
    private const PAID_TRANSACTION_STATUSES = [
        Transaction::STATUS_PAID,
        Transaction::STATUS_PROCESSING,
        Transaction::STATUS_SUCCESS,
    ];

    /**
     * Menampilkan daftar customer untuk Super Admin.
     */
    public function index(Request $request): View
    {
        $search =
            trim(
                $request
                    ->string('search')
                    ->toString()
            );

        $role =
            strtolower(
                trim(
                    $request
                        ->string('role')
                        ->toString()
                )
            );

        $status =
            strtolower(
                trim(
                    $request
                        ->string('status')
                        ->toString()
                )
            );

        $membershipStatus =
            strtolower(
                trim(
                    $request
                        ->string('membership_status')
                        ->toString()
                )
            );

        $query =
            User::query()
                ->with([
                    'roles',
                ])
                ->whereHas(
                    'roles',
                    function (Builder $query): void {
                        $query->whereIn(
                            'name',
                            self::CUSTOMER_ROLES
                        );
                    }
                )
                ->whereDoesntHave(
                    'roles',
                    function (Builder $query): void {
                        $query->whereNotIn(
                            'name',
                            self::CUSTOMER_ROLES
                        );
                    }
                )
                ->withCount([
                    'transactions',
                    'walletTransactions',
                    'walletDeposits',
                    'membershipOrders',
                    'voucherRedemptions',
                    'customerActivityLogs',
                ])
                ->withSum([
                    'transactions as successful_spending' =>
                        function (Builder $query): void {
                            $query->whereIn(
                                'status',
                                self::PAID_TRANSACTION_STATUSES
                            );
                        },
                ], 'total_price')
                ->when(
                    $search !== '',
                    function (Builder $query) use ($search): void {
                        $keyword =
                            mb_strtolower(
                                $search
                            );

                        $query->where(
                            function (Builder $query) use ($keyword): void {
                                $query
                                    ->whereRaw(
                                        'LOWER(name) LIKE ?',
                                        [
                                            '%'.$keyword.'%',
                                        ]
                                    )
                                    ->orWhereRaw(
                                        'LOWER(email) LIKE ?',
                                        [
                                            '%'.$keyword.'%',
                                        ]
                                    );
                            }
                        );
                    }
                )
                ->when(
                    in_array(
                        $role,
                        self::CUSTOMER_ROLES,
                        true
                    ),
                    function (Builder $query) use ($role): void {
                        $query->role(
                            $role
                        );
                    }
                )
                ->when(
                    in_array(
                        $status,
                        [
                            'active',
                            'inactive',
                            'suspended',
                        ],
                        true
                    ),
                    function (Builder $query) use ($status): void {
                        $query->where(
                            'status',
                            $status
                        );
                    }
                )
                ->when(
                    in_array(
                        $membershipStatus,
                        [
                            'regular',
                            'member',
                            'expired',
                        ],
                        true
                    ),
                    function (Builder $query) use ($membershipStatus): void {
                        $query->where(
                            'membership_status',
                            $membershipStatus
                        );
                    }
                );

        $customers =
            (clone $query)
                ->latest('id')
                ->paginate(15)
                ->withQueryString();

        return view(
            'pages.superadmin.customers.index',
            [
                'title' =>
                    'Customers Management - IBAYSTORE',

                'customers' =>
                    $customers,

                'customerData' =>
                    $customers
                        ->getCollection()
                        ->mapWithKeys(
                            fn (User $customer): array => [
                                $customer->id =>
                                    $this->mapCustomerForView(
                                        $customer
                                    ),
                            ]
                        )
                        ->all(),

                'stats' =>
                    $this->stats(),

                'filters' => [
                    'search' =>
                        $search,

                    'role' =>
                        $role,

                    'status' =>
                        $status,

                    'membership_status' =>
                        $membershipStatus,
                ],

                'roleOptions' => [
                    'user' =>
                        'User',

                    'member' =>
                        'Member',
                ],

                'statusOptions' => [
                    'active' =>
                        'Active',

                    'inactive' =>
                        'Inactive',

                    'suspended' =>
                        'Suspended',
                ],

                'membershipOptions' => [
                    'regular' =>
                        'Regular',

                    'member' =>
                        'Member',

                    'expired' =>
                        'Expired',
                ],
            ]
        );
    }

    /**
     * Update status customer dari panel Super Admin.
     */
    public function updateStatus(
        UpdateCustomerStatusRequest $request,
        User $customer
    ): RedirectResponse {
        $validated =
            $request->safePayload();

        $oldStatus =
            $customer->status;

        $newStatus =
            $validated['status'];

        if (
            $oldStatus === $newStatus
        ) {
            return back()->with(
                'error',
                'Status customer tidak berubah.'
            );
        }

        $message =
            trim(
                (string) (
                    $validated['message']
                    ??
                    ''
                )
            );

        if (
            $message === ''
        ) {
            $message =
                'Status customer diubah oleh Super Admin dari '
                .Str::headline($oldStatus)
                .' menjadi '
                .Str::headline($newStatus)
                .'.';
        }

        DB::transaction(
            function () use (
                $request,
                $customer,
                $oldStatus,
                $newStatus,
                $message
            ): void {
                $customer
                    ->forceFill([
                        'status' =>
                            $newStatus,
                    ])
                    ->save();

                CustomerActivityLog::query()
                    ->create([
                        'user_id' =>
                            $customer->id,

                        'actor_user_id' =>
                            $request->user()?->id,

                        'event' =>
                            CustomerActivityLog::EVENT_STATUS_UPDATED,

                        'from_status' =>
                            $oldStatus,

                        'to_status' =>
                            $newStatus,

                        'message' =>
                            $message,

                        'ip_address' =>
                            $request->ip(),

                        'user_agent' =>
                            Str::limit(
                                (string) $request->userAgent(),
                                500,
                                ''
                            ),

                        'context_json' => [
                            'source' =>
                                'superadmin_customers_panel',

                            'customer' => [
                                'id' =>
                                    $customer->id,

                                'name' =>
                                    $customer->name,

                                'email' =>
                                    $customer->email,
                            ],

                            'actor' => [
                                'id' =>
                                    $request->user()?->id,

                                'name' =>
                                    $request->user()?->name,

                                'email' =>
                                    $request->user()?->email,
                            ],
                        ],
                    ]);
            }
        );

        return back()->with(
            'success',
            'Status customer '
            .$customer->name
            .' berhasil diubah dari '
            .Str::headline($oldStatus)
            .' menjadi '
            .Str::headline($newStatus)
            .'.'
        );
    }

    /**
     * Statistik customer.
     *
     * @return array<string, mixed>
     */
    private function stats(): array
    {
        $customerQuery =
            $this->baseCustomerQuery();

        $activeQuery =
            $this
                ->baseCustomerQuery()
                ->where(
                    'status',
                    'active'
                );

        $inactiveQuery =
            $this
                ->baseCustomerQuery()
                ->where(
                    'status',
                    'inactive'
                );

        $suspendedQuery =
            $this
                ->baseCustomerQuery()
                ->where(
                    'status',
                    'suspended'
                );

        $memberQuery =
            $this
                ->baseCustomerQuery()
                ->role(
                    'member'
                );

        $regularUserQuery =
            $this
                ->baseCustomerQuery()
                ->role(
                    'user'
                );

        return [
            'total' =>
                $customerQuery->count(),

            'active' =>
                $activeQuery->count(),

            'inactive' =>
                $inactiveQuery->count(),

            'suspended' =>
                $suspendedQuery->count(),

            'users' =>
                $regularUserQuery->count(),

            'members' =>
                $memberQuery->count(),

            'wallet_balance' =>
                $this->rupiah(
                    (float) $this
                        ->baseCustomerQuery()
                        ->sum(
                            'wallet_balance'
                        )
                ),

            'total_spending' =>
                $this->rupiah(
                    (float) Transaction::query()
                        ->whereIn(
                            'status',
                            self::PAID_TRANSACTION_STATUSES
                        )
                        ->whereNotNull(
                            'user_id'
                        )
                        ->whereHas(
                            'user.roles',
                            function (Builder $query): void {
                                $query->whereIn(
                                    'name',
                                    self::CUSTOMER_ROLES
                                );
                            }
                        )
                        ->sum(
                            'total_price'
                        )
                ),
        ];
    }

    /**
     * Query dasar customer.
     */
    private function baseCustomerQuery(): Builder
    {
        return User::query()
            ->whereHas(
                'roles',
                function (Builder $query): void {
                    $query->whereIn(
                        'name',
                        self::CUSTOMER_ROLES
                    );
                }
            )
            ->whereDoesntHave(
                'roles',
                function (Builder $query): void {
                    $query->whereNotIn(
                        'name',
                        self::CUSTOMER_ROLES
                    );
                }
            );
    }

    /**
     * Mapping customer untuk Alpine modal.
     *
     * @return array<string, mixed>
     */
    private function mapCustomerForView(User $customer): array
    {
        $customer->loadMissing([
            'roles',
        ]);

        $recentTransactions =
            $customer
                ->transactions()
                ->with([
                    'game',
                    'product',
                    'paymentMethod',
                ])
                ->latest()
                ->limit(5)
                ->get()
                ->map(
                    fn (Transaction $transaction): array => [
                        'invoice_code' =>
                            $transaction->invoice_code,

                        'game' =>
                            $transaction->game?->name
                            ?: '-',

                        'product' =>
                            $transaction->product?->name
                            ?: '-',

                        'payment_method' =>
                            $transaction->paymentMethodLabel(),

                        'status' =>
                            $transaction->status,

                        'status_label' =>
                            Str::headline(
                                $transaction->status
                            ),

                        'total_price' =>
                            $this->rupiah(
                                (float) $transaction->total_price
                            ),

                        'created_at' =>
                            $this->dateTimeLabel(
                                $transaction->created_at
                            ),
                    ]
                )
                ->values()
                ->all();

        $recentWalletTransactions =
            $customer
                ->walletTransactions()
                ->latest()
                ->limit(5)
                ->get()
                ->map(
                    fn ($walletTransaction): array => [
                        'type' =>
                            $walletTransaction->transaction_type,

                        'type_label' =>
                            Str::headline(
                                $walletTransaction->transaction_type
                            ),

                        'amount' =>
                            $this->rupiah(
                                (float) $walletTransaction->amount
                            ),

                        'balance_before' =>
                            $this->rupiah(
                                (float) $walletTransaction->balance_before
                            ),

                        'balance_after' =>
                            $this->rupiah(
                                (float) $walletTransaction->balance_after
                            ),

                        'description' =>
                            $walletTransaction->description
                            ?: '-',

                        'reference_type' =>
                            $walletTransaction->reference_type
                            ?: '-',

                        'reference_id' =>
                            $walletTransaction->reference_id
                            ?: '-',

                        'created_at' =>
                            $this->dateTimeLabel(
                                $walletTransaction->created_at
                            ),
                    ]
                )
                ->values()
                ->all();

        $recentActivityLogs =
            $customer
                ->customerActivityLogs()
                ->with([
                    'actor',
                ])
                ->latest()
                ->limit(10)
                ->get()
                ->map(
                    fn (CustomerActivityLog $log): array => [
                        'id' =>
                            $log->id,

                        'event' =>
                            $log->eventLabel(),

                        'from_status' =>
                            $log->fromStatusLabel(),

                        'to_status' =>
                            $log->toStatusLabel(),

                        'message' =>
                            $log->message
                            ?: '-',

                        'actor_name' =>
                            $log->actorName(),

                        'actor_email' =>
                            $log->actorEmail(),

                        'ip_address' =>
                            $log->ip_address
                            ?: '-',

                        'created_at' =>
                            $this->dateTimeLabel(
                                $log->created_at
                            ),
                    ]
                )
                ->values()
                ->all();

        return [
            'id' =>
                $customer->id,

            'status_update_url' =>
                route(
                    'superadmin.customers.update-status',
                    $customer
                ),

            'name' =>
                $customer->name,

            'email' =>
                $customer->email,

            'initial' =>
                $customer->initials(),

            'status' =>
                $customer->status,

            'status_label' =>
                Str::headline(
                    $customer->status
                ),

            'roles' =>
                $customer
                    ->roles
                    ->pluck(
                        'name'
                    )
                    ->values()
                    ->all(),

            'role_label' =>
                $this->customerRoleLabel(
                    $customer
                ),

            'wallet_balance' =>
                $this->rupiah(
                    (float) $customer->wallet_balance
                ),

            'wallet_balance_raw' =>
                (float) $customer->wallet_balance,

            'membership_status' =>
                $customer->membership_status
                ?: 'regular',

            'membership_label' =>
                $customer->isMemberActive()
                    ? 'Active Member'
                    : Str::headline(
                        $customer->membership_status
                        ?: 'regular'
                    ),

            'is_member_active' =>
                $customer->isMemberActive(),

            'member_since' =>
                $this->dateTimeLabel(
                    $customer->member_since
                ),

            'member_expires_at' =>
                $this->dateTimeLabel(
                    $customer->member_expires_at
                ),

            'email_verified_at' =>
                $this->dateTimeLabel(
                    $customer->email_verified_at
                ),

            'last_login_at' =>
                $this->dateTimeLabel(
                    $customer->last_login_at
                ),

            'last_login_ip' =>
                $customer->last_login_ip
                ?: '-',

            'created_at' =>
                $this->dateTimeLabel(
                    $customer->created_at
                ),

            'updated_at' =>
                $this->dateTimeLabel(
                    $customer->updated_at
                ),

            'counts' => [
                'transactions' =>
                    (int) (
                        $customer->transactions_count
                        ??
                        0
                    ),

                'wallet_transactions' =>
                    (int) (
                        $customer->wallet_transactions_count
                        ??
                        0
                    ),

                'wallet_deposits' =>
                    (int) (
                        $customer->wallet_deposits_count
                        ??
                        0
                    ),

                'membership_orders' =>
                    (int) (
                        $customer->membership_orders_count
                        ??
                        0
                    ),

                'voucher_redemptions' =>
                    (int) (
                        $customer->voucher_redemptions_count
                        ??
                        0
                    ),

                'activity_logs' =>
                    (int) (
                        $customer->customer_activity_logs_count
                        ??
                        0
                    ),
            ],

            'successful_spending' =>
                $this->rupiah(
                    (float) (
                        $customer->successful_spending
                        ??
                        0
                    )
                ),

            'recent_transactions' =>
                $recentTransactions,

            'recent_wallet_transactions' =>
                $recentWalletTransactions,

            'recent_activity_logs' =>
                $recentActivityLogs,
        ];
    }

    /**
     * Label role customer.
     */
    private function customerRoleLabel(User $customer): string
    {
        if (
            $customer->hasRole(
                'member'
            )
        ) {
            return 'Member';
        }

        return 'User';
    }

    /**
     * Format rupiah.
     */
    private function rupiah(float $amount): string
    {
        return 'Rp '
            .number_format(
                $amount,
                0,
                ',',
                '.'
            );
    }

    /**
     * Format tanggal waktu.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if (
            $value === null
        ) {
            return '-';
        }

        return $value
            ->timezone(
                'Asia/Jakarta'
            )
            ->translatedFormat(
                'd F Y, H:i'
            )
            .' WIB';
    }
}