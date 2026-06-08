<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdatePromoRequest extends FormRequest
{
    /**
     * Route sudah dilindungi permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi data sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $termsText = trim(
            (string) $this->input(
                'terms_text'
            )
        );

        $terms = collect(
            preg_split(
                '/\r\n|\r|\n/',
                $termsText
            ) ?: []
        )
            ->map(
                fn (string $term): string =>
                    trim(
                        $term
                    )
            )
            ->filter()
            ->values()
            ->all();

        $this->merge([
            'title' => trim(
                (string) $this->input(
                    'title'
                )
            ),

            'short_title' => filled(
                $this->input(
                    'short_title'
                )
            )
                ? trim(
                    (string) $this->input(
                        'short_title'
                    )
                )
                : null,

            'slug' => Str::slug(
                trim(
                    (string) $this->input(
                        'slug'
                    )
                )
            ),

            'category_label' => filled(
                $this->input(
                    'category_label'
                )
            )
                ? trim(
                    (string) $this->input(
                        'category_label'
                    )
                )
                : null,

            'description' => trim(
                (string) $this->input(
                    'description'
                )
            ),

            'icon' => filled(
                $this->input(
                    'icon'
                )
            )
                ? trim(
                    (string) $this->input(
                        'icon'
                    )
                )
                : '🎁',

            'badge_text' => filled(
                $this->input(
                    'badge_text'
                )
            )
                ? trim(
                    (string) $this->input(
                        'badge_text'
                    )
                )
                : null,

            'starts_at' => filled(
                $this->input(
                    'starts_at'
                )
            )
                ? $this->input(
                    'starts_at'
                )
                : null,

            'ends_at' => filled(
                $this->input(
                    'ends_at'
                )
            )
                ? $this->input(
                    'ends_at'
                )
                : null,

            'terms' => $terms,

            'is_public' => $this->boolean(
                'is_public'
            ),

            'is_active' => $this->boolean(
                'is_active'
            ),
        ]);
    }

    /**
     * Aturan validasi update promo.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $promo = $this->route(
            'promo'
        );

        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:190',
            ],

            'short_title' => [
                'nullable',
                'string',
                'max:120',
            ],

            'slug' => [
                'required',
                'string',
                'max:190',

                Rule::unique(
                    'promos',
                    'slug'
                )->ignore(
                    $promo
                ),
            ],

            'category_label' => [
                'nullable',
                'string',
                'max:120',
            ],

            'description' => [
                'required',
                'string',
                'min:10',
                'max:4000',
            ],

            'icon' => [
                'required',
                'string',
                'max:30',
            ],

            'banner_gradient' => [
                'required',
                'string',
                'max:255',
            ],

            'badge_text' => [
                'nullable',
                'string',
                'max:80',
            ],

            'audience' => [
                'required',
                Rule::in([
                    'all',
                    'guest',
                    'user',
                    'member',
                ]),
            ],

            'terms' => [
                'nullable',
                'array',
            ],

            'terms.*' => [
                'string',
                'max:500',
            ],

            'is_public' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],

            'game_ids' => [
                'nullable',
                'array',
            ],

            'game_ids.*' => [
                'integer',
                Rule::exists(
                    'games',
                    'id'
                ),
            ],

            'voucher_ids' => [
                'nullable',
                'array',
            ],

            'voucher_ids.*' => [
                'integer',

                Rule::exists(
                    'vouchers',
                    'id'
                )->whereNull(
                    'deleted_at'
                ),
            ],
        ];
    }

    /**
     * Pesan validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' =>
                'Judul promo wajib diisi.',

            'title.min' =>
                'Judul promo minimal terdiri dari 3 karakter.',

            'slug.required' =>
                'Slug promo wajib diisi.',

            'slug.unique' =>
                'Slug promo sudah digunakan.',

            'description.required' =>
                'Deskripsi promo wajib diisi.',

            'description.min' =>
                'Deskripsi promo minimal terdiri dari 10 karakter.',

            'banner_gradient.required' =>
                'Banner gradient wajib dipilih.',

            'audience.required' =>
                'Target audience promo wajib dipilih.',

            'audience.in' =>
                'Target audience promo tidak valid.',

            'ends_at.after_or_equal' =>
                'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',

            'game_ids.*.exists' =>
                'Salah satu target game tidak ditemukan.',

            'voucher_ids.*.exists' =>
                'Salah satu voucher tidak ditemukan.',
        ];
    }
}
