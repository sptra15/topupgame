<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Promo extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Target audience campaign.
     */
    public const AUDIENCE_ALL = 'all';

    public const AUDIENCE_GUEST = 'guest';

    public const AUDIENCE_USER = 'user';

    public const AUDIENCE_MEMBER = 'member';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'short_title',
        'slug',
        'category_label',
        'description',
        'icon',
        'banner_gradient',
        'badge_text',
        'audience',
        'terms',
        'is_public',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    /**
     * Casting tipe data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'terms' => 'array',
            'is_public' => 'boolean',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    /**
     * Game yang menjadi target promo.
     */
    public function games(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                Game::class,
                'game_promo'
            )
            ->withTimestamps();
    }

    /**
     * Voucher yang terhubung dengan promo.
     */
    public function vouchers(): HasMany
    {
        return $this->hasMany(
            Voucher::class
        );
    }

    /**
     * Filter promo yang dapat tampil kepada customer.
     *
     * Promo upcoming tetap dapat ditampilkan agar customer
     * mengetahui campaign yang akan datang.
     */
    public function scopePubliclyVisible(
        Builder $query
    ): Builder {
        return $query
            ->where(
                'is_public',
                true
            )
            ->where(
                'is_active',
                true
            )
            ->where(
                function (Builder $query): void {
                    $query
                        ->whereNull(
                            'ends_at'
                        )
                        ->orWhere(
                            'ends_at',
                            '>=',
                            now()
                        );
                }
            );
    }

    /**
     * Filter promo yang aktif saat ini.
     */
    public function scopeCurrentlyActive(
        Builder $query
    ): Builder {
        return $query
            ->where(
                'is_active',
                true
            )
            ->where(
                function (Builder $query): void {
                    $query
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
                function (Builder $query): void {
                    $query
                        ->whereNull(
                            'ends_at'
                        )
                        ->orWhere(
                            'ends_at',
                            '>=',
                            now()
                        );
                }
            );
    }

    /**
     * Menentukan status lifecycle campaign.
     */
    public function lifecycleStatus(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        if (
            $this->starts_at !== null &&
            now()->lt(
                $this->starts_at
            )
        ) {
            return 'scheduled';
        }

        if (
            $this->ends_at !== null &&
            now()->gt(
                $this->ends_at
            )
        ) {
            return 'expired';
        }

        return 'active';
    }

    /**
     * Label status campaign.
     */
    public function lifecycleLabel(): string
    {
        return match (
            $this->lifecycleStatus()
        ) {
            'scheduled' =>
                'Scheduled',

            'expired' =>
                'Expired',

            'inactive' =>
                'Inactive',

            default =>
                'Active',
        };
    }

    /**
     * Class badge status.
     */
    public function lifecycleClass(): string
    {
        return match (
            $this->lifecycleStatus()
        ) {
            'scheduled' =>
                'border-blue-500/20 bg-blue-500/10 text-blue-300',

            'expired' =>
                'border-gray-500/20 bg-gray-500/10 text-gray-400',

            'inactive' =>
                'border-red-500/20 bg-red-500/10 text-red-300',

            default =>
                'border-green-500/20 bg-green-500/10 text-green-300',
        };
    }

    /**
     * Label audience.
     */
    public function audienceLabel(): string
    {
        return match (
            $this->audience
        ) {
            self::AUDIENCE_GUEST =>
                'Guest Only',

            self::AUDIENCE_USER =>
                'User Login Only',

            self::AUDIENCE_MEMBER =>
                'Member Only',

            default =>
                'Semua Customer',
        };
    }

    /**
     * Mengambil voucher utama yang masih aktif.
     */
    public function primaryVoucher(): ?Voucher
    {
        $vouchers = $this->relationLoaded(
            'vouchers'
        )
            ? $this->vouchers
            : $this
                ->vouchers()
                ->get();

        return $vouchers
            ->first(
                fn (Voucher $voucher): bool =>
                    $voucher->isCurrentlyActive()
            );
    }

    /**
     * Ringkasan target game.
     */
    public function gameTargetLabel(): string
    {
        $games = $this->relationLoaded(
            'games'
        )
            ? $this->games
            : $this
                ->games()
                ->get();

        if ($games->isEmpty()) {
            return 'Semua Game';
        }

        if ($games->count() === 1) {
            return (string) $games
                ->first()
                ?->name;
        }

        return $games
            ->take(2)
            ->pluck('name')
            ->implode(', ')
            .' +'
            .($games->count() - 2)
            .' lainnya';
    }

    /**
     * Periode promo untuk tampilan.
     */
    public function periodLabel(): string
    {
        $start = $this->starts_at
            ? $this
                ->starts_at
                ->format('d M Y')
            : 'Sekarang';

        $end = $this->ends_at
            ? $this
                ->ends_at
                ->format('d M Y')
            : 'Tanpa batas';

        return $start
            .' — '
            .$end;
    }

    /**
     * URL tujuan promo.
     */
    public function destinationUrl(): string
    {
        $games = $this->relationLoaded(
            'games'
        )
            ? $this->games
            : $this
                ->games()
                ->get();

        $firstGame = $games
            ->first();

        if ($firstGame) {
            return route(
                'games.show',
                $firstGame->slug
            );
        }

        return route(
            'games.index'
        );
    }
}
