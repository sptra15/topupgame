<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminSidebarBadgeManager
{
    /**
     * Ambil semua badge count untuk sidebar admin.
     *
     * @return array<string, int>
     */
    public function all(): array
    {
        return [
            'transactions_pending' => $this->pendingTransactions(),
            'testimonials_pending' => $this->pendingTestimonials(),
            'payments_manual_review' => $this->manualReviewPayments(),
            'wallet_deposits_pending' => $this->pendingWalletDeposits(),
            'blogs_draft' => $this->draftBlogs(),
            'promos_active' => $this->activePromos(),
        ];
    }

    /**
     * Format angka badge.
     */
    public function format(int $count): string
    {
        if ($count > 99) {
            return '99+';
        }

        return (string) $count;
    }

    /**
     * Hitung transaksi yang perlu dipantau.
     */
    private function pendingTransactions(): int
    {
        return $this->countIfTableExists(
            table: 'transactions',
            callback: function (Builder $query): Builder {
                if (! Schema::hasColumn('transactions', 'status')) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->whereIn('status', [
                    'pending',
                    'paid',
                    'processing',
                ]);
            }
        );
    }

    /**
     * Hitung testimoni pending.
     */
    private function pendingTestimonials(): int
    {
        return $this->countIfTableExists(
            table: 'customer_testimonials',
            callback: function (Builder $query): Builder {
                if (! Schema::hasColumn('customer_testimonials', 'status')) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->where('status', 'pending');
            }
        );
    }

    /**
     * Hitung pembayaran yang perlu manual review.
     */
    private function manualReviewPayments(): int
    {
        return $this->countIfTableExists(
            table: 'payments',
            callback: function (Builder $query): Builder {
                if (Schema::hasColumn('payments', 'manual_review_required')) {
                    return $query->where('manual_review_required', true);
                }

                if (Schema::hasColumn('payments', 'status')) {
                    return $query->whereIn('status', [
                        'manual_review',
                        'review',
                        'pending_review',
                        'challenge',
                    ]);
                }

                return $query->whereRaw('1 = 0');
            }
        );
    }

    /**
     * Hitung wallet deposit pending.
     */
    private function pendingWalletDeposits(): int
    {
        return $this->countIfTableExists(
            table: 'wallet_deposits',
            callback: function (Builder $query): Builder {
                if (! Schema::hasColumn('wallet_deposits', 'status')) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->where('status', 'pending');
            }
        );
    }

    /**
     * Hitung blog draft.
     */
    private function draftBlogs(): int
    {
        return $this->countIfTableExists(
            table: 'blogs',
            callback: function (Builder $query): Builder {
                if (! Schema::hasColumn('blogs', 'status')) {
                    return $query->whereRaw('1 = 0');
                }

                return $query->where('status', 'draft');
            }
        );
    }

    /**
     * Hitung promo aktif.
     */
    private function activePromos(): int
    {
        return $this->countIfTableExists(
            table: 'promos',
            callback: function (Builder $query): Builder {
                if (Schema::hasColumn('promos', 'is_active')) {
                    $query->where('is_active', true);
                }

                if (Schema::hasColumn('promos', 'is_public')) {
                    $query->where('is_public', true);
                }

                return $query;
            }
        );
    }

    /**
     * Count helper agar tidak error kalau tabel belum ada.
     */
    private function countIfTableExists(
        string $table,
        Closure $callback
    ): int {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        try {
            $query = DB::table($table);

            $query = $callback($query);

            return (int) $query->count();
        } catch (\Throwable) {
            return 0;
        }
    }
}