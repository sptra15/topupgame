<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UpdateSystemSettingRequest;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SystemSettingController extends Controller
{
    /**
     * Menampilkan halaman System Settings.
     */
    public function index(Request $request): View
    {
        $groups =
            $this->settingGroups();

        $requestedGroup =
            strtolower(
                trim(
                    $request
                        ->string('group')
                        ->toString()
                )
            );

        $activeGroup =
            array_key_exists(
                $requestedGroup,
                $groups
            )
                ? $requestedGroup
                : 'general';

        $settings =
            SystemSetting::query()
                ->orderBy(
                    'group'
                )
                ->orderBy(
                    'sort_order'
                )
                ->orderBy(
                    'label'
                )
                ->get();

        return view(
            'pages.superadmin.system-settings.index',
            [
                'title' =>
                    'System Settings - IBAYSTORE',

                'groups' =>
                    $groups,

                'activeGroup' =>
                    $activeGroup,

                'groupedSettings' =>
                    $this->groupedSettings(
                        settings:
                            $settings,

                        groups:
                            $groups,
                    ),

                'settingData' =>
                    $settings
                        ->mapWithKeys(
                            fn (SystemSetting $setting): array => [
                                $setting->key =>
                                    $this->mapSettingForView(
                                        setting:
                                            $setting,
                                    ),
                            ]
                        )
                        ->all(),

                'stats' =>
                    $this->stats(
                        settings:
                            $settings,

                        activeGroup:
                            $activeGroup,
                    ),

                'publicSettingsPreview' =>
                    $this->publicSettingsPreview(),

                'types' =>
                    SystemSetting::TYPES,
            ]
        );
    }

    /**
     * Update system settings.
     */
    public function update(UpdateSystemSettingRequest $request): RedirectResponse
    {
        $payload =
            $request->normalizedSettings();

        $activeGroup =
            strtolower(
                trim(
                    (string) $request->input(
                        'active_group',
                        'general'
                    )
                )
            );

        if (
            empty(
                $payload
            )
        ) {
            return redirect()
                ->route(
                    'superadmin.system-settings.index',
                    [
                        'group' =>
                            $activeGroup,
                    ]
                )
                ->with(
                    'error',
                    'Tidak ada pengaturan yang bisa diperbarui.'
                );
        }

        $updated = 0;

        DB::transaction(
            function () use ($payload, &$updated): void {
                $settings =
                    SystemSetting::query()
                        ->editable()
                        ->whereIn(
                            'key',
                            array_keys(
                                $payload
                            )
                        )
                        ->get()
                        ->keyBy(
                            'key'
                        );

                foreach ($payload as $key => $value) {
                    /** @var SystemSetting|null $setting */
                    $setting =
                        $settings->get(
                            $key
                        );

                    if (! $setting) {
                        continue;
                    }

                    $oldValue =
                        $setting->value;

                    if (
                        (string) $oldValue
                        ===
                        (string) $value
                    ) {
                        continue;
                    }

                    $setting
                        ->forceFill([
                            'value' =>
                                $value,
                        ])
                        ->save();

                    $updated++;
                }
            }
        );

        SystemSetting::clearCache();

        return redirect()
            ->route(
                'superadmin.system-settings.index',
                [
                    'group' =>
                        $activeGroup,
                ]
            )
            ->with(
                'success',
                $updated > 0
                    ? "{$updated} pengaturan berhasil diperbarui."
                    : 'Tidak ada perubahan data pengaturan.'
            );
    }

    /**
     * Clear cache System Settings dari halaman Super Admin.
     */
    public function clearCache(Request $request): RedirectResponse
    {
        SystemSetting::clearCache();

        $activeGroup =
            strtolower(
                trim(
                    (string) $request->input(
                        'group',
                        'general'
                    )
                )
            );

        return redirect()
            ->route(
                'superadmin.system-settings.index',
                [
                    'group' =>
                        $activeGroup,
                ]
            )
            ->with(
                'success',
                'Cache System Settings berhasil dibersihkan.'
            );
    }

    /**
     * Group setting yang tersedia.
     *
     * @return array<string, string>
     */
    private function settingGroups(): array
    {
        $defaultGroups =
            SystemSetting::GROUPS;

        $databaseGroups =
            SystemSetting::query()
                ->select(
                    'group'
                )
                ->distinct()
                ->pluck(
                    'group'
                )
                ->filter()
                ->mapWithKeys(
                    fn (string $group): array => [
                        $group =>
                            $defaultGroups[$group]
                            ??
                            Str::headline(
                                $group
                            ),
                    ]
                )
                ->all();

        return array_merge(
            $defaultGroups,
            $databaseGroups
        );
    }

    /**
     * Kelompokkan setting untuk view.
     *
     * @param Collection<int, SystemSetting> $settings
     * @param array<string, string> $groups
     *
     * @return array<string, array<string, mixed>>
     */
    private function groupedSettings(
        Collection $settings,
        array $groups
    ): array {
        $grouped =
            [];

        foreach ($groups as $groupKey => $groupLabel) {
            $items =
                $settings
                    ->where(
                        'group',
                        $groupKey
                    )
                    ->values();

            $grouped[$groupKey] = [
                'key' =>
                    $groupKey,

                'label' =>
                    $groupLabel,

                'description' =>
                    $this->groupDescription(
                        group:
                            $groupKey,
                    ),

                'icon' =>
                    $this->groupIcon(
                        group:
                            $groupKey,
                    ),

                'count' =>
                    $items->count(),

                'editable_count' =>
                    $items
                        ->where(
                            'is_locked',
                            false
                        )
                        ->count(),

                'locked_count' =>
                    $items
                        ->where(
                            'is_locked',
                            true
                        )
                        ->count(),

                'public_count' =>
                    $items
                        ->where(
                            'is_public',
                            true
                        )
                        ->count(),

                'settings' =>
                    $items
                        ->map(
                            fn (SystemSetting $setting): array =>
                                $this->mapSettingForView(
                                    setting:
                                        $setting,
                                )
                        )
                        ->all(),
            ];
        }

        return $grouped;
    }

    /**
     * Mapping setting untuk view.
     *
     * @return array<string, mixed>
     */
    private function mapSettingForView(SystemSetting $setting): array
    {
        return [
            'id' =>
                $setting->id,

            'group' =>
                $setting->group,

            'group_label' =>
                $setting->groupLabel(),

            'key' =>
                $setting->key,

            'label' =>
                $setting->label,

            'value' =>
                $setting->formValue(),

            'typed_value' =>
                $setting->typedValue(),

            'display_value' =>
                $this->displayValue(
                    setting:
                        $setting,
                ),

            'type' =>
                $setting->type,

            'type_label' =>
                $setting->typeLabel(),

            'options' =>
                $setting->options_json
                ?:
                [],

            'description' =>
                $setting->description,

            'is_public' =>
                (bool) $setting->is_public,

            'is_locked' =>
                (bool) $setting->is_locked,

            'sort_order' =>
                (int) $setting->sort_order,

            'status_label' =>
                $setting->is_locked
                    ? 'Locked'
                    : 'Editable',

            'visibility_label' =>
                $setting->is_public
                    ? 'Public'
                    : 'Private',

            'updated_at' =>
                $setting->updated_at
                    ? $setting
                        ->updated_at
                        ->timezone(
                            'Asia/Jakarta'
                        )
                        ->translatedFormat(
                            'd F Y, H:i'
                        )
                        .' WIB'
                    : '-',
        ];
    }

    /**
     * Statistik settings.
     *
     * @param Collection<int, SystemSetting> $settings
     *
     * @return array<string, mixed>
     */
    private function stats(
        Collection $settings,
        string $activeGroup
    ): array {
        $activeGroupSettings =
            $settings
                ->where(
                    'group',
                    $activeGroup
                );

        return [
            'total' =>
                $settings->count(),

            'groups' =>
                $settings
                    ->pluck(
                        'group'
                    )
                    ->unique()
                    ->count(),

            'editable' =>
                $settings
                    ->where(
                        'is_locked',
                        false
                    )
                    ->count(),

            'locked' =>
                $settings
                    ->where(
                        'is_locked',
                        true
                    )
                    ->count(),

            'public' =>
                $settings
                    ->where(
                        'is_public',
                        true
                    )
                    ->count(),

            'private' =>
                $settings
                    ->where(
                        'is_public',
                        false
                    )
                    ->count(),

            'boolean_enabled' =>
                $settings
                    ->filter(
                        fn (SystemSetting $setting): bool =>
                            $setting->type === 'boolean'
                            &&
                            $setting->isTruthy()
                    )
                    ->count(),

            'active_group_total' =>
                $activeGroupSettings->count(),

            'active_group_editable' =>
                $activeGroupSettings
                    ->where(
                        'is_locked',
                        false
                    )
                    ->count(),

            'active_group_locked' =>
                $activeGroupSettings
                    ->where(
                        'is_locked',
                        true
                    )
                    ->count(),

            'last_updated' =>
                optional(
                    $settings
                        ->sortByDesc(
                            'updated_at'
                        )
                        ->first()
                        ?->updated_at
                )
                    ->timezone(
                        'Asia/Jakarta'
                    )
                    ?->translatedFormat(
                        'd F Y, H:i'
                    )
                .' WIB',
        ];
    }

    /**
     * Preview setting public untuk frontend.
     *
     * @return array<int, array<string, mixed>>
     */
    private function publicSettingsPreview(): array
    {
        return SystemSetting::query()
            ->public()
            ->orderBy(
                'group'
            )
            ->orderBy(
                'sort_order'
            )
            ->limit(
                12
            )
            ->get()
            ->map(
                fn (SystemSetting $setting): array =>
                    $this->mapSettingForView(
                        setting:
                            $setting,
                    )
            )
            ->all();
    }

    /**
     * Display value agar enak dibaca.
     */
    private function displayValue(SystemSetting $setting): string
    {
        if (
            $setting->value === null
            ||
            $setting->value === ''
        ) {
            return '-';
        }

        if (
            $setting->type === 'boolean'
        ) {
            return $setting->isTruthy()
                ? 'Aktif'
                : 'Nonaktif';
        }

        if (
            $setting->type === 'select'
        ) {
            $options =
                $setting->options_json
                ?:
                [];

            return $options[$setting->value]
                ??
                (string) $setting->value;
        }

        if (
            $setting->type === 'textarea'
        ) {
            return Str::limit(
                (string) $setting->value,
                120
            );
        }

        if (
            $setting->type === 'image'
        ) {
            return filled(
                $setting->value
            )
                ? (string) $setting->value
                : '-';
        }

        return (string) $setting->value;
    }

    /**
     * Deskripsi group.
     */
    private function groupDescription(string $group): string
    {
        return match ($group) {
            'general' =>
                'Pengaturan dasar website seperti nama, tagline, timezone, dan panel name.',

            'brand' =>
                'Pengaturan identitas brand seperti logo, warna utama, favicon, dan dark mode.',

            'contact' =>
                'Pengaturan kontak support seperti email, telepon, WhatsApp, alamat, dan jam operasional.',

            'seo' =>
                'Pengaturan SEO dasar seperti title, description, keywords, robots, dan open graph image.',

            'checkout' =>
                'Pengaturan fitur checkout seperti guest checkout, user checkout, wallet, voucher, dan expired transaksi.',

            'maintenance' =>
                'Pengaturan maintenance preview yang bisa ditampilkan dari frontend tanpa php artisan down.',

            'footer' =>
                'Pengaturan footer seperti deskripsi, copyright, dan social media links.',

            'notification_security' =>
                'Pengaturan keamanan Notification Center seperti threshold bulk action, export spike, window deteksi, dan cleanup resolved alert.',

            default =>
                'Pengaturan tambahan untuk konfigurasi sistem.',
        };
    }

    /**
     * Icon group.
     */
    private function groupIcon(string $group): string
    {
        return match ($group) {
            'general' =>
                '⚙️',

            'brand' =>
                '🎨',

            'contact' =>
                '☎️',

            'seo' =>
                '🔎',

            'checkout' =>
                '🛒',

            'maintenance' =>
                '🚧',

            'footer' =>
                '📌',

            'notification_security' =>
                '🛡️',

            default =>
                '🧩',
        };
    }
}
