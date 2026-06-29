<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\SystemSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class UpdateSystemSettingRequest extends FormRequest
{
    /**
     * Cek izin akses.
     */
    public function authorize(): bool
    {
        $user =
            $this->user();

        return $user !== null
            &&
            $user->hasRole('super_admin')
            &&
            $user->can('system-settings.manage');
    }

    /**
     * Normalisasi data awal.
     */
    protected function prepareForValidation(): void
    {
        $settings =
            $this->input(
                'settings',
                []
            );

        if (
            ! is_array(
                $settings
            )
        ) {
            return;
        }

        $normalized = [];

        foreach ($settings as $key => $value) {
            $normalized[
                trim(
                    (string) $key
                )
            ] =
                is_string(
                    $value
                )
                    ? trim(
                        $value
                    )
                    : $value;
        }

        $this->merge([
            'settings' =>
                $normalized,
        ]);
    }

    /**
     * Rule dasar.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'settings' => [
                'required',
                'array',
                'min:1',
            ],

            'settings.*' => [
                'nullable',
            ],
        ];
    }

    /**
     * Validasi lanjutan berdasarkan data di tabel system_settings.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(
            function (Validator $validator): void {
                $settings =
                    $this->input(
                        'settings',
                        []
                    );

                if (
                    ! is_array(
                        $settings
                    )
                ) {
                    return;
                }

                $submittedKeys =
                    collect(
                        array_keys(
                            $settings
                        )
                    )
                        ->map(
                            fn (mixed $key): string =>
                                trim(
                                    (string) $key
                                )
                        )
                        ->filter()
                        ->values();

                if (
                    $submittedKeys->isEmpty()
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'settings',
                            'Minimal satu pengaturan harus dikirim.'
                        );

                    return;
                }

                $databaseSettings =
                    $this->settingsFromDatabase(
                        keys:
                            $submittedKeys,
                    );

                foreach ($submittedKeys as $key) {
                    /** @var SystemSetting|null $setting */
                    $setting =
                        $databaseSettings->get(
                            $key
                        );

                    if (! $setting) {
                        $validator
                            ->errors()
                            ->add(
                                "settings.{$key}",
                                "Pengaturan dengan key {$key} tidak ditemukan."
                            );

                        continue;
                    }

                    if (
                        $setting->is_locked
                    ) {
                        $validator
                            ->errors()
                            ->add(
                                "settings.{$key}",
                                "Pengaturan {$setting->label} sedang dikunci dan tidak bisa diubah."
                            );

                        continue;
                    }

                    $this->validateValueBySettingType(
                        validator:
                            $validator,

                        setting:
                            $setting,

                        value:
                            $settings[$key]
                            ??
                            null,
                    );
                }
            }
        );
    }

    /**
     * Pesan validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'settings.required' =>
                'Data pengaturan wajib dikirim.',

            'settings.array' =>
                'Format data pengaturan tidak valid.',

            'settings.min' =>
                'Minimal satu pengaturan harus dikirim.',
        ];
    }

    /**
     * Ambil settings dari database berdasarkan key.
     *
     * @param Collection<int, string> $keys
     *
     * @return Collection<string, SystemSetting>
     */
    private function settingsFromDatabase(Collection $keys): Collection
    {
        return SystemSetting::query()
            ->whereIn(
                'key',
                $keys->all()
            )
            ->get()
            ->keyBy(
                'key'
            );
    }

    /**
     * Validasi value berdasarkan type setting.
     */
    private function validateValueBySettingType(
        Validator $validator,
        SystemSetting $setting,
        mixed $value
    ): void {
        $field =
            "settings.{$setting->key}";

        $label =
            $setting->label;

        $type =
            $setting->type;

        if (
            $this->isEmptyValue(
                value:
                    $value,
            )
        ) {
            if (
                $this->isRequiredSetting(
                    setting:
                        $setting,
                )
            ) {
                $validator
                    ->errors()
                    ->add(
                        $field,
                        "{$label} wajib diisi."
                    );
            }

            return;
        }

        match ($type) {
            'text' =>
                $this->validateText(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,

                    max:
                        255,
                ),

            'textarea' =>
                $this->validateText(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,

                    max:
                        5000,
                ),

            'email' =>
                $this->validateEmail(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,
                ),

            'url',
            'image' =>
                $this->validateUrlOrPath(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,
                ),

            'phone' =>
                $this->validatePhone(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,
                ),

            'number' =>
                $this->validateNumber(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,

                    setting:
                        $setting,
                ),

            'boolean' =>
                $this->validateBoolean(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,
                ),

            'select' =>
                $this->validateSelect(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,

                    setting:
                        $setting,
                ),

            'color' =>
                $this->validateColor(
                    validator:
                        $validator,

                    field:
                        $field,

                    label:
                        $label,

                    value:
                        $value,
                ),

            default =>
                $validator
                    ->errors()
                    ->add(
                        $field,
                        "Tipe pengaturan {$type} pada {$label} belum didukung."
                    ),
        };
    }

    /**
     * Validasi text atau textarea.
     */
    private function validateText(
        Validator $validator,
        string $field,
        string $label,
        mixed $value,
        int $max
    ): void {
        if (
            ! is_string(
                $value
            )
            &&
            ! is_numeric(
                $value
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus berupa teks."
                );

            return;
        }

        if (
            Str::length(
                (string) $value
            )
            >
            $max
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} maksimal {$max} karakter."
                );
        }
    }

    /**
     * Validasi email.
     */
    private function validateEmail(
        Validator $validator,
        string $field,
        string $label,
        mixed $value
    ): void {
        $value =
            (string) $value;

        if (
            ! filter_var(
                $value,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus menggunakan format email yang valid."
                );

            return;
        }

        if (
            Str::length(
                $value
            )
            >
            255
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} maksimal 255 karakter."
                );
        }
    }

    /**
     * Validasi URL atau path relatif.
     */
    private function validateUrlOrPath(
        Validator $validator,
        string $field,
        string $label,
        mixed $value
    ): void {
        $value =
            trim(
                (string) $value
            );

        if (
            Str::length(
                $value
            )
            >
            2048
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} maksimal 2048 karakter."
                );

            return;
        }

        if (
            $this->isValidUrl(
                value:
                    $value,
            )
            ||
            $this->isValidRelativePath(
                value:
                    $value,
            )
        ) {
            return;
        }

        $validator
            ->errors()
            ->add(
                $field,
                "{$label} harus berupa URL valid atau path relatif seperti /storage/logo.png."
            );
    }

    /**
     * Validasi nomor telepon.
     */
    private function validatePhone(
        Validator $validator,
        string $field,
        string $label,
        mixed $value
    ): void {
        $value =
            preg_replace(
                '/\s+/',
                '',
                (string) $value
            );

        if (
            ! preg_match(
                '/^[0-9+\-()]{6,30}$/',
                $value
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus berupa nomor telepon yang valid."
                );
        }
    }

    /**
     * Validasi angka.
     */
    private function validateNumber(
        Validator $validator,
        string $field,
        string $label,
        mixed $value,
        SystemSetting $setting
    ): void {
        if (
            ! is_numeric(
                $value
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus berupa angka."
                );

            return;
        }

        $number =
            (float) $value;

        if (
            $number < 0
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} tidak boleh kurang dari 0."
                );
        }

        if (
            $setting->key === 'transaction_expiry_minutes'
            &&
            (
                $number < 5
                ||
                $number > 1440
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus antara 5 sampai 1440 menit."
                );
        }
    }

    /**
     * Validasi boolean.
     */
    private function validateBoolean(
        Validator $validator,
        string $field,
        string $label,
        mixed $value
    ): void {
        $allowed = [
            '0',
            '1',
            0,
            1,
            true,
            false,
            'true',
            'false',
            'on',
            'off',
            'yes',
            'no',
        ];

        if (
            ! in_array(
                $value,
                $allowed,
                true
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus bernilai aktif atau nonaktif."
                );
        }
    }

    /**
     * Validasi select berdasarkan options_json.
     */
    private function validateSelect(
        Validator $validator,
        string $field,
        string $label,
        mixed $value,
        SystemSetting $setting
    ): void {
        $options =
            $setting->options_json
            ?:
            [];

        $allowedValues =
            array_keys(
                $options
            );

        if (
            empty(
                $allowedValues
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} tidak memiliki opsi pilihan."
                );

            return;
        }

        if (
            ! in_array(
                (string) $value,
                $allowedValues,
                true
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus dipilih dari opsi yang tersedia."
                );
        }
    }

    /**
     * Validasi warna hex.
     */
    private function validateColor(
        Validator $validator,
        string $field,
        string $label,
        mixed $value
    ): void {
        if (
            ! is_string(
                $value
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus berupa kode warna."
                );

            return;
        }

        if (
            ! preg_match(
                '/^#[0-9A-Fa-f]{6}$/',
                trim(
                    $value
                )
            )
        ) {
            $validator
                ->errors()
                ->add(
                    $field,
                    "{$label} harus menggunakan format warna hex, contoh #7C3AED."
                );
        }
    }

    /**
     * Ambil payload yang sudah aman untuk disimpan.
     *
     * @return array<string, string|null>
     */
    public function normalizedSettings(): array
    {
        $settings =
            $this->input(
                'settings',
                []
            );

        if (
            ! is_array(
                $settings
            )
        ) {
            return [];
        }

        $databaseSettings =
            SystemSetting::query()
                ->whereIn(
                    'key',
                    array_keys(
                        $settings
                    )
                )
                ->get()
                ->keyBy(
                    'key'
                );

        $normalized = [];

        foreach ($settings as $key => $value) {
            /** @var SystemSetting|null $setting */
            $setting =
                $databaseSettings->get(
                    $key
                );

            if (
                ! $setting
                ||
                $setting->is_locked
            ) {
                continue;
            }

            $normalized[$key] =
                $this->normalizeValue(
                    value:
                        $value,

                    setting:
                        $setting,
                );
        }

        return $normalized;
    }

    /**
     * Normalisasi value sesuai type.
     */
    private function normalizeValue(
        mixed $value,
        SystemSetting $setting
    ): ?string {
        if (
            $this->isEmptyValue(
                value:
                    $value,
            )
        ) {
            return null;
        }

        return match ($setting->type) {
            'boolean' =>
                $this->truthy(
                    value:
                        $value,
                )
                    ? '1'
                    : '0',

            'number' =>
                $this->normalizeNumber(
                    value:
                        $value,

                    setting:
                        $setting,
                ),

            'email' =>
                strtolower(
                    trim(
                        (string) $value
                    )
                ),

            'color' =>
                strtoupper(
                    trim(
                        (string) $value
                    )
                ),

            'phone' =>
                preg_replace(
                    '/\s+/',
                    '',
                    trim(
                        (string) $value
                    )
                )
                ?: null,

            default =>
                trim(
                    (string) $value
                ),
        };
    }

    /**
     * Normalisasi number.
     */
    private function normalizeNumber(
        mixed $value,
        SystemSetting $setting
    ): string {
        if (
            $setting->key === 'transaction_expiry_minutes'
        ) {
            return (string) max(
                5,
                min(
                    1440,
                    (int) $value
                )
            );
        }

        $number =
            (float) $value;

        if (
            floor(
                $number
            )
            ===
            $number
        ) {
            return (string) (int) $number;
        }

        return (string) $number;
    }

    /**
     * Apakah value kosong.
     */
    private function isEmptyValue(mixed $value): bool
    {
        return $value === null
            ||
            (
                is_string(
                    $value
                )
                &&
                trim(
                    $value
                )
                ===
                ''
            );
    }

    /**
     * Setting wajib isi.
     */
    private function isRequiredSetting(SystemSetting $setting): bool
    {
        return in_array(
            $setting->key,
            [
                'site_name',
                'brand_logo_text',
                'brand_primary_color',
                'brand_secondary_color',
                'brand_accent_color',
                'support_email',
                'seo_title',
                'seo_description',
                'transaction_expiry_minutes',
            ],
            true
        );
    }

    /**
     * Cek URL valid.
     */
    private function isValidUrl(string $value): bool
    {
        return filter_var(
            $value,
            FILTER_VALIDATE_URL
        )
        &&
        in_array(
            parse_url(
                $value,
                PHP_URL_SCHEME
            ),
            [
                'http',
                'https',
            ],
            true
        );
    }

    /**
     * Cek path relatif aman.
     */
    private function isValidRelativePath(string $value): bool
    {
        if (
            ! str_starts_with(
                $value,
                '/'
            )
            &&
            ! str_starts_with(
                $value,
                'storage/'
            )
            &&
            ! str_starts_with(
                $value,
                'assets/'
            )
            &&
            ! str_starts_with(
                $value,
                'images/'
            )
        ) {
            return false;
        }

        return ! str_contains(
            $value,
            '..'
        )
        &&
        ! str_contains(
            $value,
            '\\'
        );
    }

    /**
     * Konversi boolean.
     */
    private function truthy(mixed $value): bool
    {
        if (
            is_bool(
                $value
            )
        ) {
            return $value;
        }

        if (
            is_numeric(
                $value
            )
        ) {
            return (int) $value === 1;
        }

        return in_array(
            strtolower(
                trim(
                    (string) $value
                )
            ),
            [
                '1',
                'true',
                'yes',
                'on',
                'enabled',
                'active',
            ],
            true
        );
    }
}
