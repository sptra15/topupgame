<?php

namespace App\Services;

use App\Models\Promo;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Throwable;

class PromoService
{
    /**
     * Menyimpan campaign promo beserta relasi game dan voucher.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function create(
        array $payload
    ): Promo {
        return DB::transaction(
            function () use (
                $payload
            ): Promo {
                $promo = Promo::query()
                    ->create(
                        $this->promoPayload(
                            $payload
                        )
                    );

                $this->syncRelations(
                    promo: $promo,
                    payload: $payload,
                );

                return $promo->fresh([
                    'games',
                    'vouchers',
                ]);
            }
        );
    }

    /**
     * Memperbarui campaign promo.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function update(
        Promo $promo,
        array $payload
    ): Promo {
        return DB::transaction(
            function () use (
                $promo,
                $payload
            ): Promo {
                $promo->update(
                    $this->promoPayload(
                        $payload
                    )
                );

                $this->syncRelations(
                    promo: $promo,
                    payload: $payload,
                );

                return $promo->fresh([
                    'games',
                    'vouchers',
                ]);
            }
        );
    }

    /**
     * Menyinkronkan target game dan voucher.
     *
     * Voucher yang tidak lagi dipilih dilepas dari promo,
     * tetapi tidak dihapus dari database.
     *
     * @param array<string, mixed> $payload
     */
    private function syncRelations(
        Promo $promo,
        array $payload
    ): void {
        $gameIds = collect(
            $payload['game_ids']
            ?? []
        )
            ->map(
                fn ($id): int =>
                    (int) $id
            )
            ->filter()
            ->unique()
            ->values()
            ->all();

        $voucherIds = collect(
            $payload['voucher_ids']
            ?? []
        )
            ->map(
                fn ($id): int =>
                    (int) $id
            )
            ->filter()
            ->unique()
            ->values()
            ->all();

        /**
         * Game kosong berarti promo berlaku untuk semua game.
         */
        $promo
            ->games()
            ->sync(
                $gameIds
            );

        /**
         * Lepaskan voucher lama yang sudah tidak dipilih.
         */
        Voucher::query()
            ->where(
                'promo_id',
                $promo->id
            )
            ->whereNotIn(
                'id',
                $voucherIds
            )
            ->update([
                'promo_id' => null,
            ]);

        /**
         * Hubungkan voucher pilihan ke promo.
         *
         * Jika voucher sebelumnya terhubung ke promo lain,
         * relasinya dipindahkan ke campaign saat ini.
         */
        if ($voucherIds !== []) {
            Voucher::query()
                ->whereIn(
                    'id',
                    $voucherIds
                )
                ->update([
                    'promo_id' =>
                        $promo->id,
                ]);
        }
    }

    /**
     * Mengambil hanya field milik tabel promos.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function promoPayload(
        array $payload
    ): array {
        return [
            'title' =>
                $payload['title'],

            'short_title' =>
                $payload['short_title']
                ?? null,

            'slug' =>
                $payload['slug'],

            'category_label' =>
                $payload['category_label']
                ?? null,

            'description' =>
                $payload['description'],

            'icon' =>
                $payload['icon'],

            'banner_gradient' =>
                $payload['banner_gradient'],

            'badge_text' =>
                $payload['badge_text']
                ?? null,

            'audience' =>
                $payload['audience'],

            'terms' =>
                $payload['terms']
                ?? [],

            'is_public' =>
                $payload['is_public'],

            'is_active' =>
                $payload['is_active'],

            'starts_at' =>
                $payload['starts_at']
                ?? null,

            'ends_at' =>
                $payload['ends_at']
                ?? null,
        ];
    }
}
