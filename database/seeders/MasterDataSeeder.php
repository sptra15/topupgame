<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Membuat data awal katalog game.
     */
    public function run(): void
    {
        $categories = $this->seedCategories();

        $games = $this->seedGames(
            $categories
        );

        $this->seedProducts(
            $games
        );
    }

    /**
     * Membuat kategori game.
     *
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        $categorySeeds = [
            [
                'name' => 'MOBA',
                'slug' => 'moba',
                'icon' => '⚔️',
                'description' => 'Game multiplayer online battle arena.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Battle Royale',
                'slug' => 'battle-royale',
                'icon' => '🔥',
                'description' => 'Game survival dan battle royale.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'FPS',
                'slug' => 'fps',
                'icon' => '🎯',
                'description' => 'Game first-person shooter dan tactical shooter.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'RPG',
                'slug' => 'rpg',
                'icon' => '✨',
                'description' => 'Game role-playing dengan karakter dan petualangan.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Voucher',
                'slug' => 'voucher',
                'icon' => '🎫',
                'description' => 'Voucher digital dan saldo platform.',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        $categories = [];

        foreach ($categorySeeds as $seed) {
            $category = Category::updateOrCreate(
                [
                    'slug' => $seed['slug'],
                ],
                $seed
            );

            $categories[$category->slug] = $category;
        }

        return $categories;
    }

    /**
     * Membuat daftar game.
     *
     * @param array<string, Category> $categories
     * @return array<string, Game>
     */
    private function seedGames(array $categories): array
    {
        $gameSeeds = [
            [
                'category_slug' => 'moba',
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'short_name' => 'ML',
                'publisher' => 'Moonton',
                'description' => 'Top up Diamond Mobile Legends cepat, aman, dan diproses otomatis.',
                'icon' => '⚔️',
                'gradient' => 'from-violet-600 via-indigo-800 to-slate-950',
                'accent' => 'violet',
                'badge' => 'Popular',
                'badge_class' => 'bg-violet-500/20 text-violet-200',
                'requires_server' => true,
                'id_label' => 'User ID',
                'id_placeholder' => 'Contoh: 123456789',
                'server_label' => 'Zone ID',
                'server_placeholder' => 'Contoh: 1234',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'battle-royale',
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'short_name' => 'FF',
                'publisher' => 'Garena',
                'description' => 'Top up Diamond Free Fire dengan pilihan nominal lengkap.',
                'icon' => '🔥',
                'gradient' => 'from-red-600 via-orange-800 to-slate-950',
                'accent' => 'red',
                'badge' => 'Best Seller',
                'badge_class' => 'bg-red-500/20 text-red-200',
                'requires_server' => false,
                'id_label' => 'Player ID',
                'id_placeholder' => 'Contoh: 123456789',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'battle-royale',
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'short_name' => 'PUBG',
                'publisher' => 'Tencent Games',
                'description' => 'Isi ulang UC PUBG Mobile secara praktis dan cepat.',
                'icon' => '🎯',
                'gradient' => 'from-yellow-600 via-amber-800 to-slate-950',
                'accent' => 'yellow',
                'badge' => 'Trending',
                'badge_class' => 'bg-yellow-500/20 text-yellow-100',
                'requires_server' => false,
                'id_label' => 'Player ID',
                'id_placeholder' => 'Contoh: 5123456789',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'fps',
                'name' => 'Valorant',
                'slug' => 'valorant',
                'short_name' => 'VAL',
                'publisher' => 'Riot Games',
                'description' => 'Beli Valorant Points untuk skin, bundle, dan item favoritmu.',
                'icon' => '⚡',
                'gradient' => 'from-cyan-600 via-blue-800 to-slate-950',
                'accent' => 'cyan',
                'badge' => 'Popular',
                'badge_class' => 'bg-cyan-500/20 text-cyan-100',
                'requires_server' => true,
                'id_label' => 'Riot ID',
                'id_placeholder' => 'Contoh: PlayerName',
                'server_label' => 'Tagline',
                'server_placeholder' => 'Contoh: 1234',
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_slug' => 'rpg',
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'short_name' => 'GI',
                'publisher' => 'HoYoverse',
                'description' => 'Genesis Crystals dan Blessing of the Welkin Moon.',
                'icon' => '✨',
                'gradient' => 'from-blue-600 via-violet-800 to-slate-950',
                'accent' => 'blue',
                'badge' => 'RPG',
                'badge_class' => 'bg-blue-500/20 text-blue-100',
                'requires_server' => true,
                'id_label' => 'UID',
                'id_placeholder' => 'Contoh: 800123456',
                'server_label' => 'Server',
                'server_placeholder' => 'Contoh: Asia',
                'sort_order' => 5,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'rpg',
                'name' => 'Honkai Star Rail',
                'slug' => 'honkai-star-rail',
                'short_name' => 'HSR',
                'publisher' => 'HoYoverse',
                'description' => 'Oneiric Shards dan Express Supply Pass.',
                'icon' => '🌌',
                'gradient' => 'from-fuchsia-600 via-violet-800 to-slate-950',
                'accent' => 'fuchsia',
                'badge' => 'New',
                'badge_class' => 'bg-fuchsia-500/20 text-fuchsia-100',
                'requires_server' => true,
                'id_label' => 'UID',
                'id_placeholder' => 'Contoh: 800123456',
                'server_label' => 'Server',
                'server_placeholder' => 'Contoh: Asia',
                'sort_order' => 6,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'fps',
                'name' => 'Call of Duty Mobile',
                'slug' => 'call-of-duty-mobile',
                'short_name' => 'CODM',
                'publisher' => 'Activision',
                'description' => 'COD Points untuk Battle Pass dan item eksklusif.',
                'icon' => '💥',
                'gradient' => 'from-gray-600 via-slate-800 to-slate-950',
                'accent' => 'gray',
                'badge' => 'FPS',
                'badge_class' => 'bg-gray-500/20 text-gray-100',
                'requires_server' => false,
                'id_label' => 'Player ID',
                'id_placeholder' => 'Contoh: 674123456789',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 7,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'moba',
                'name' => 'Arena of Valor',
                'slug' => 'arena-of-valor',
                'short_name' => 'AOV',
                'publisher' => 'Garena',
                'description' => 'Voucher Arena of Valor dengan pilihan nominal lengkap.',
                'icon' => '🛡️',
                'gradient' => 'from-emerald-600 via-teal-800 to-slate-950',
                'accent' => 'emerald',
                'badge' => 'MOBA',
                'badge_class' => 'bg-emerald-500/20 text-emerald-100',
                'requires_server' => false,
                'id_label' => 'Player ID',
                'id_placeholder' => 'Contoh: 123456789',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 8,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'fps',
                'name' => 'Point Blank',
                'slug' => 'point-blank',
                'short_name' => 'PB',
                'publisher' => 'Zepetto',
                'description' => 'PB Cash untuk membeli item dan perlengkapan karakter.',
                'icon' => '🔫',
                'gradient' => 'from-orange-600 via-red-800 to-slate-950',
                'accent' => 'orange',
                'badge' => 'FPS',
                'badge_class' => 'bg-orange-500/20 text-orange-100',
                'requires_server' => false,
                'id_label' => 'User ID',
                'id_placeholder' => 'Contoh: nickname-player',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 9,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'moba',
                'name' => 'Honor of Kings',
                'slug' => 'honor-of-kings',
                'short_name' => 'HOK',
                'publisher' => 'Level Infinite',
                'description' => 'Tokens Honor of Kings untuk berbagai item premium.',
                'icon' => '👑',
                'gradient' => 'from-amber-600 via-yellow-800 to-slate-950',
                'accent' => 'amber',
                'badge' => 'New',
                'badge_class' => 'bg-amber-500/20 text-amber-100',
                'requires_server' => false,
                'id_label' => 'Player ID',
                'id_placeholder' => 'Contoh: 123456789',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 10,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'voucher',
                'name' => 'Steam Wallet',
                'slug' => 'steam-wallet',
                'short_name' => 'STEAM',
                'publisher' => 'Valve',
                'description' => 'Voucher Steam Wallet untuk membeli game favoritmu.',
                'icon' => '🎫',
                'gradient' => 'from-slate-600 via-blue-800 to-slate-950',
                'accent' => 'slate',
                'badge' => 'Voucher',
                'badge_class' => 'bg-slate-500/20 text-slate-100',
                'requires_server' => false,
                'id_label' => 'Email Tujuan',
                'id_placeholder' => 'Contoh: email@example.com',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 11,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_slug' => 'voucher',
                'name' => 'Google Play',
                'slug' => 'google-play',
                'short_name' => 'GP',
                'publisher' => 'Google',
                'description' => 'Voucher Google Play untuk aplikasi dan game Android.',
                'icon' => '▶️',
                'gradient' => 'from-green-600 via-emerald-800 to-slate-950',
                'accent' => 'green',
                'badge' => 'Voucher',
                'badge_class' => 'bg-green-500/20 text-green-100',
                'requires_server' => false,
                'id_label' => 'Email Tujuan',
                'id_placeholder' => 'Contoh: email@example.com',
                'server_label' => null,
                'server_placeholder' => null,
                'sort_order' => 12,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        $games = [];

        foreach ($gameSeeds as $seed) {
            $categorySlug = $seed['category_slug'];

            unset(
                $seed['category_slug']
            );

            $seed['category_id'] = $categories[$categorySlug]->id;

            $game = Game::updateOrCreate(
                [
                    'slug' => $seed['slug'],
                ],
                $seed
            );

            $games[$game->slug] = $game;
        }

        return $games;
    }

    /**
     * Membuat produk dan harga regular awal.
     *
     * @param array<string, Game> $games
     */
    private function seedProducts(array $games): void
    {
        $productSeeds = [
            'mobile-legends' => [
                ['ml-5', '5 Diamond', '5 Diamond Mobile Legends', 1800, null, null, '💎'],
                ['ml-12', '12 Diamond', '11 + 1 Bonus Diamond', 3900, null, null, '💎'],
                ['ml-28', '28 Diamond', '25 + 3 Bonus Diamond', 8500, null, 'Popular', '💎'],
                ['ml-59', '59 Diamond', '53 + 6 Bonus Diamond', 16500, 18000, 'Hemat', '💎'],
                ['ml-85', '85 Diamond', '77 + 8 Bonus Diamond', 23500, null, null, '💎'],
                ['ml-172', '172 Diamond', '156 + 16 Bonus Diamond', 46500, 50000, 'Best Seller', '💎'],
                ['ml-weekly', 'Weekly Diamond Pass', 'Bonus Diamond selama 7 hari', 28500, null, 'Subscription', '🎟️'],
            ],

            'free-fire' => [
                ['ff-70', '70 Diamond', '70 Diamond Free Fire', 10000, null, null, '💎'],
                ['ff-140', '140 Diamond', '140 Diamond Free Fire', 19000, 21000, 'Hemat', '💎'],
                ['ff-355', '355 Diamond', '355 Diamond Free Fire', 47000, null, 'Popular', '💎'],
            ],

            'pubg-mobile' => [
                ['pubg-60', '60 UC', '60 UC PUBG Mobile', 15000, null, null, '🎯'],
                ['pubg-325', '325 UC', '325 UC PUBG Mobile', 74000, 78000, 'Popular', '🎯'],
                ['pubg-660', '660 UC', '660 UC PUBG Mobile', 145000, null, 'Best Seller', '🎯'],
            ],

            'valorant' => [
                ['val-125', '125 Points', '125 Valorant Points', 15000, null, null, '⚡'],
                ['val-420', '420 Points', '420 Valorant Points', 50000, null, 'Popular', '⚡'],
                ['val-700', '700 Points', '700 Valorant Points', 80000, 85000, 'Hemat', '⚡'],
            ],

            'genshin-impact' => [
                ['gi-60', '60 Genesis Crystals', '60 Genesis Crystals', 15000, null, null, '✨'],
                ['gi-300', '300 Genesis Crystals', '300 Genesis Crystals', 75000, null, 'Popular', '✨'],
                ['gi-welkin', 'Blessing of the Welkin Moon', 'Welkin Moon selama 30 hari', 76000, null, 'Subscription', '🎟️'],
            ],

            'honkai-star-rail' => [
                ['hsr-60', '60 Oneiric Shards', '60 Oneiric Shards', 15000, null, null, '🌌'],
                ['hsr-300', '300 Oneiric Shards', '300 Oneiric Shards', 75000, null, 'Popular', '🌌'],
                ['hsr-pass', 'Express Supply Pass', 'Express Supply Pass selama 30 hari', 76000, null, 'Subscription', '🎟️'],
            ],

            'call-of-duty-mobile' => [
                ['codm-80', '80 CP', '80 COD Points', 15000, null, null, '💥'],
                ['codm-420', '420 CP', '420 COD Points', 70000, null, 'Popular', '💥'],
                ['codm-880', '880 CP', '880 COD Points', 140000, 145000, 'Hemat', '💥'],
            ],

            'arena-of-valor' => [
                ['aov-40', '40 Voucher', '40 Voucher Arena of Valor', 10000, null, null, '🛡️'],
                ['aov-90', '90 Voucher', '90 Voucher Arena of Valor', 20000, null, 'Popular', '🛡️'],
                ['aov-230', '230 Voucher', '230 Voucher Arena of Valor', 50000, null, null, '🛡️'],
            ],

            'point-blank' => [
                ['pb-1200', '1.200 PB Cash', '1.200 PB Cash', 10000, null, null, '🔫'],
                ['pb-6000', '6.000 PB Cash', '6.000 PB Cash', 50000, null, 'Popular', '🔫'],
                ['pb-12000', '12.000 PB Cash', '12.000 PB Cash', 100000, null, null, '🔫'],
            ],

            'honor-of-kings' => [
                ['hok-80', '80 Tokens', '80 Tokens Honor of Kings', 15000, null, null, '👑'],
                ['hok-240', '240 Tokens', '240 Tokens Honor of Kings', 43000, null, 'Popular', '👑'],
                ['hok-400', '400 Tokens', '400 Tokens Honor of Kings', 70000, 75000, 'Hemat', '👑'],
            ],

            'steam-wallet' => [
                ['steam-12', 'Steam Wallet Rp 12.000', 'Voucher Steam Wallet Indonesia', 14000, null, null, '🎫'],
                ['steam-45', 'Steam Wallet Rp 45.000', 'Voucher Steam Wallet Indonesia', 49000, null, 'Popular', '🎫'],
                ['steam-90', 'Steam Wallet Rp 90.000', 'Voucher Steam Wallet Indonesia', 97000, null, null, '🎫'],
            ],

            'google-play' => [
                ['gp-20', 'Google Play Rp 20.000', 'Voucher Google Play Indonesia', 22000, null, null, '▶️'],
                ['gp-50', 'Google Play Rp 50.000', 'Voucher Google Play Indonesia', 53000, null, 'Popular', '▶️'],
                ['gp-100', 'Google Play Rp 100.000', 'Voucher Google Play Indonesia', 104000, null, null, '▶️'],
            ],
        ];

        foreach ($productSeeds as $gameSlug => $products) {
            foreach ($products as $index => $seed) {
                [
                    $sku,
                    $name,
                    $description,
                    $sellingPrice,
                    $originalPrice,
                    $badge,
                    $icon,
                ] = $seed;

                $product = Product::updateOrCreate(
                    [
                        'sku' => $sku,
                    ],
                    [
                        'game_id' => $games[$gameSlug]->id,
                        'provider_sku' => null,
                        'name' => $name,
                        'description' => $description,
                        'icon' => $icon,
                        'badge' => $badge,
                        'fulfillment_type' => 'instant',
                        'sort_order' => $index + 1,
                        'is_featured' => $badge !== null,
                        'is_active' => true,
                    ]
                );

                ProductPrice::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'price_type' => 'regular',
                    ],
                    [
                        /**
                         * Hanya data simulasi awal.
                         *
                         * Cost price asli diambil dari Digiflazz
                         * pada tahap integrasi supplier.
                         */
                        'cost_price' => round(
                            $sellingPrice * 0.85,
                            2
                        ),
                        'selling_price' => $sellingPrice,
                        'original_price' => $originalPrice,
                        'currency' => 'IDR',
                        'starts_at' => null,
                        'ends_at' => null,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
