<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VoucherController extends Controller
{
    /**
     * Menampilkan voucher yang dapat dilihat oleh akun login.
     *
     * Aturan audience:
     *
     * - guest  : tidak ditampilkan pada dashboard
     * - all    : tampil untuk user dan member
     * - user   : tampil untuk akun login termasuk member
     * - member : hanya tampil untuk member aktif
     *
     * Super admin hanya membuka dashboard customer sebagai preview,
     * sehingga voucher khusus member tidak ditampilkan.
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

            'status' => [
                'nullable',
                'string',
                Rule::in([
                    'all',
                    'available',
                    'used',
                    'scheduled',
                    'expired',
                ]),
            ],
        ]);

        $keyword = trim(
            (string) (
                $validated['q']
                ?? ''
            )
        );

        $selectedStatus = (string) (
            $validated['status']
            ?? 'all'
        );

        $allowedAudiences =
            $this->allowedAudiences(
                $user
            );

        /**
         * Query dasar digunakan untuk statistik.
         *
         * Voucher guest sengaja tidak dimasukkan karena halaman ini
         * hanya dapat dibuka setelah customer login.
         */
        $baseQuery = Voucher::query()
            ->whereIn(
                'audience',
                $allowedAudiences
            );

        /**
         * Query utama daftar voucher.
         *
         * Redemption yang dimuat hanya milik user login agar
         * status Sudah Digunakan dapat ditampilkan dengan aman.
         */
        $voucherQuery = Voucher::query()
            ->with([
                'promo',

                'redemptions' =>
                    function (
                        Builder $query
                    ) use (
                        $user
                    ): void {
                        $query
                            ->where(
                                'user_id',
                                $user->id
                            )
                            ->latest(
                                'redeemed_at'
                            );
                    },
            ])
            ->whereIn(
                'audience',
                $allowedAudiences
            );

        /**
         * Pencarian voucher.
         *
         * PostgreSQL menggunakan ILIKE agar pencarian tidak
         * sensitif terhadap huruf besar dan kecil.
         */
        if (
            $keyword
            !==
            ''
        ) {
            $voucherQuery->where(
                function (
                    Builder $query
                ) use (
                    $keyword
                ): void {
                    $query
                        ->where(
                            'code',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'name',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'description',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhereHas(
                            'promo',
                            function (
                                Builder $promoQuery
                            ) use (
                                $keyword
                            ): void {
                                $promoQuery->where(
                                    'title',
                                    'ilike',
                                    '%'
                                    .$keyword
                                    .'%'
                                );
                            }
                        );
                }
            );
        }

        /**
         * Terapkan filter lifecycle voucher.
         */
        $this->applyStatusFilter(
            query:
                $voucherQuery,

            status:
                $selectedStatus,

            user:
                $user,
        );

        /**
         * Urutan daftar:
         *
         * 1. voucher aktif
         * 2. voucher yang sudah dimulai
         * 3. voucher dengan batas waktu terdekat
         * 4. ID terbaru
         */
        $vouchers = $voucherQuery
            ->orderByDesc(
                'is_active'
            )
            ->orderByRaw(
                '
                    CASE
                        WHEN starts_at IS NULL THEN 0
                        WHEN starts_at <= ? THEN 0
                        ELSE 1
                    END
                ',
                [
                    now(),
                ]
            )
            ->orderBy(
                'ends_at'
            )
            ->latest(
                'id'
            )
            ->paginate(
                12
            )
            ->withQueryString();

        /**
         * Tambahkan metadata UI tanpa membuat kolom baru pada tabel.
         */
        $vouchers
            ->getCollection()
            ->transform(
                function (
                    Voucher $voucher
                ) use (
                    $user
                ): Voucher {
                    $voucher->setAttribute(
                        'ui_state',
                        $this->resolveUiState(
                            voucher:
                                $voucher,

                            user:
                                $user,
                        )
                    );

                    $voucher->setAttribute(
                        'user_redemption',
                        $voucher
                            ->redemptions
                            ->first()
                    );

                    return $voucher;
                }
            );

        /**
         * Statistik voucher customer.
         */
        $summary = [
            'all' =>
                (clone $baseQuery)
                    ->count(),

            'available' =>
                $this
                    ->availableQuery(
                        query:
                            clone $baseQuery,

                        user:
                            $user,
                    )
                    ->count(),

            'used' =>
                (clone $baseQuery)
                    ->whereHas(
                        'redemptions',
                        function (
                            Builder $query
                        ) use (
                            $user
                        ): void {
                            $query->where(
                                'user_id',
                                $user->id
                            );
                        }
                    )
                    ->count(),

            'expiring_soon' =>
                $this
                    ->availableQuery(
                        query:
                            clone $baseQuery,

                        user:
                            $user,
                    )
                    ->whereNotNull(
                        'ends_at'
                    )
                    ->whereBetween(
                        'ends_at',
                        [
                            now(),
                            now()->addDays(
                                7
                            ),
                        ]
                    )
                    ->count(),
        ];

        return view(
            'pages.dashboard.vouchers',
            [
                'title' =>
                    'Voucher Saya - IBAYSTORE',

                'user' =>
                    $user,

                'vouchers' =>
                    $vouchers,

                'summary' =>
                    $summary,

                'keyword' =>
                    $keyword,

                'selectedStatus' =>
                    $selectedStatus,

                'isMemberActive' =>
                    $user->isMemberActive(),

                'isSuperAdminPreview' =>
                    $user->hasRole(
                        'super_admin'
                    ),
            ]
        );
    }

    /**
     * Menentukan audience voucher yang boleh dilihat.
     *
     * Regular user:
     *
     * - all
     * - user
     *
     * Member aktif:
     *
     * - all
     * - user
     * - member
     *
     * Super admin preview:
     *
     * - all
     * - user
     *
     * @return array<int, string>
     */
    private function allowedAudiences(
        User $user
    ): array {
        $audiences = [
            Voucher::AUDIENCE_ALL,
            Voucher::AUDIENCE_USER,
        ];

        if (
            $user->isMemberActive()
            &&
            ! $user->hasRole(
                'super_admin'
            )
        ) {
            $audiences[] =
                Voucher::AUDIENCE_MEMBER;
        }

        return $audiences;
    }

    /**
     * Menerapkan filter status voucher.
     */
    private function applyStatusFilter(
        Builder $query,
        string $status,
        User $user
    ): void {
        if (
            $status
            ===
            'available'
        ) {
            $this->availableQuery(
                query:
                    $query,

                user:
                    $user,
            );

            return;
        }

        if (
            $status
            ===
            'used'
        ) {
            $query->whereHas(
                'redemptions',
                function (
                    Builder $redemptionQuery
                ) use (
                    $user
                ): void {
                    $redemptionQuery->where(
                        'user_id',
                        $user->id
                    );
                }
            );

            return;
        }

        if (
            $status
            ===
            'scheduled'
        ) {
            $query
                ->where(
                    'is_active',
                    true
                )
                ->whereNotNull(
                    'starts_at'
                )
                ->where(
                    'starts_at',
                    '>',
                    now()
                );

            return;
        }

        if (
            $status
            ===
            'expired'
        ) {
            $query->where(
                function (
                    Builder $expiredQuery
                ): void {
                    $expiredQuery
                        ->where(
                            'is_active',
                            false
                        )
                        ->orWhere(
                            function (
                                Builder $dateQuery
                            ): void {
                                $dateQuery
                                    ->whereNotNull(
                                        'ends_at'
                                    )
                                    ->where(
                                        'ends_at',
                                        '<',
                                        now()
                                    );
                            }
                        )
                        ->orWhere(
                            function (
                                Builder $quotaQuery
                            ): void {
                                $quotaQuery
                                    ->whereNotNull(
                                        'usage_limit'
                                    )
                                    ->whereColumn(
                                        'used_count',
                                        '>=',
                                        'usage_limit'
                                    );
                            }
                        );
                }
            );
        }
    }

    /**
     * Query voucher yang masih dapat digunakan user.
     */
    private function availableQuery(
        Builder $query,
        User $user
    ): Builder {
        return $query
            ->where(
                'is_active',
                true
            )
            ->where(
                function (
                    Builder $startsAtQuery
                ): void {
                    $startsAtQuery
                        ->whereNull(
                            'starts_at'
                        )
                        ->orWhere(
                            'starts_at',
                            '<=',
                            now()
                        );
                }
            )
            ->where(
                function (
                    Builder $endsAtQuery
                ): void {
                    $endsAtQuery
                        ->whereNull(
                            'ends_at'
                        )
                        ->orWhere(
                            'ends_at',
                            '>=',
                            now()
                        );
                }
            )
            ->where(
                function (
                    Builder $usageLimitQuery
                ): void {
                    $usageLimitQuery
                        ->whereNull(
                            'usage_limit'
                        )
                        ->orWhereColumn(
                            'used_count',
                            '<',
                            'usage_limit'
                        );
                }
            )
            ->whereDoesntHave(
                'redemptions',
                function (
                    Builder $redemptionQuery
                ) use (
                    $user
                ): void {
                    $redemptionQuery->where(
                        'user_id',
                        $user->id
                    );
                }
            );
    }

    /**
     * Menentukan status voucher untuk tampilan dashboard customer.
     *
     * @return array{
     *     key: string,
     *     label: string,
     *     description: string,
     *     class: string,
     *     icon: string
     * }
     */
    private function resolveUiState(
        Voucher $voucher,
        User $user
    ): array {
        $alreadyUsed = $voucher
            ->redemptions
            ->contains(
                fn (
                    $redemption
                ): bool =>
                    (int) $redemption->user_id
                    ===
                    (int) $user->id
            );

        if ($alreadyUsed) {
            return [
                'key' =>
                    'used',

                'label' =>
                    'Sudah Digunakan',

                'description' =>
                    'Voucher ini sudah pernah digunakan oleh akun Anda.',

                'class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',

                'icon' =>
                    '✅',
            ];
        }

        if (! $voucher->is_active) {
            return [
                'key' =>
                    'inactive',

                'label' =>
                    'Tidak Aktif',

                'description' =>
                    'Voucher telah dinonaktifkan oleh administrator.',

                'class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',

                'icon' =>
                    '🚫',
            ];
        }

        if (
            $voucher->starts_at
            &&
            $voucher
                ->starts_at
                ->isFuture()
        ) {
            return [
                'key' =>
                    'scheduled',

                'label' =>
                    'Belum Dimulai',

                'description' =>
                    'Voucher dapat digunakan setelah periode promo dimulai.',

                'class' =>
                    'border-blue-500/20 bg-blue-500/10 text-blue-300',

                'icon' =>
                    '🗓️',
            ];
        }

        if (
            $voucher->ends_at
            &&
            $voucher
                ->ends_at
                ->isPast()
        ) {
            return [
                'key' =>
                    'expired',

                'label' =>
                    'Kedaluwarsa',

                'description' =>
                    'Masa berlaku voucher telah berakhir.',

                'class' =>
                    'border-orange-500/20 bg-orange-500/10 text-orange-300',

                'icon' =>
                    '⌛',
            ];
        }

        if (
            $voucher
                ->hasReachedUsageLimit()
        ) {
            return [
                'key' =>
                    'quota_exhausted',

                'label' =>
                    'Kuota Habis',

                'description' =>
                    'Kuota penggunaan voucher sudah habis.',

                'class' =>
                    'border-red-500/20 bg-red-500/10 text-red-300',

                'icon' =>
                    '❌',
            ];
        }

        return [
            'key' =>
                'available',

            'label' =>
                'Tersedia',

            'description' =>
                'Voucher dapat digunakan ketika melakukan top up.',

            'class' =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            'icon' =>
                '🎁',
        ];
    }
}
