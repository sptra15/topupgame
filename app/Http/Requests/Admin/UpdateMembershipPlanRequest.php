<?php

namespace App\Http\Requests\Admin;

use App\Models\MembershipPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateMembershipPlanRequest extends FormRequest
{
    /**
     * Admin yang telah melewati middleware route boleh
     * memperbarui paket membership.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Normalisasi payload sebelum validasi.
     *
     * Benefit dari textarea diubah menjadi array JSON:
     *
     * Harga khusus member
     * Voucher eksklusif
     * Promo pilihan
     *
     * menjadi:
     *
     * [
     *     'Harga khusus member',
     *     'Voucher eksklusif',
     *     'Promo pilihan',
     * ]
     */
    protected function prepareForValidation(): void
    {
        $name = trim(
            (string) $this->input(
                'name'
            )
        );

        $slugInput = trim(
            (string) $this->input(
                'slug'
            )
        );

        $benefitsText = trim(
            (string) $this->input(
                'benefits_text'
            )
        );

        /**
         * Setiap baris menjadi satu benefit.
         *
         * Baris kosong dan benefit duplikat dibuang.
         */
        $benefits = collect(
            preg_split(
                '/\r\n|\r|\n/',
                $benefitsText
            )
            ?: []
        )
            ->map(
                fn (
                    string $benefit
                ): string =>
                    trim(
                        $benefit
                    )
            )
            ->filter()
            ->unique()
            ->values()
            ->all();

        $this->merge([
            'name' =>
                $name,

            /**
             * Jika slug dikosongkan, buat otomatis dari nama.
             */
            'slug' =>
                Str::slug(
                    $slugInput !== ''
                        ? $slugInput
                        : $name
                ),

            'description' =>
                $this->filled(
                    'description'
                )
                    ? trim(
                        (string) $this->input(
                            'description'
                        )
                    )
                    : null,

            'badge' =>
                $this->filled(
                    'badge'
                )
                    ? trim(
                        (string) $this->input(
                            'badge'
                        )
                    )
                    : null,

            'benefits' =>
                $benefits,

            /**
             * Checkbox HTML tidak dikirim browser ketika tidak
             * dicentang. boolean() memastikan nilai akhirnya tetap
             * true atau false.
             */
            'is_featured' =>
                $this->boolean(
                    'is_featured'
                ),

            'is_active' =>
                $this->boolean(
                    'is_active'
                ),

            'sort_order' =>
                $this->filled(
                    'sort_order'
                )
                    ? $this->integer(
                        'sort_order'
                    )
                    : 0,
        ]);
    }

    /**
     * Aturan validasi perubahan paket membership.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /**
         * Route menggunakan parameter:
         *
         * {membershipPlan}
         *
         * Laravel biasanya mengubah parameter tersebut langsung
         * menjadi model MembershipPlan melalui route model binding.
         */
        $membershipPlan =
            $this->route(
                'membershipPlan'
            );

        /**
         * Ambil ID secara aman.
         *
         * Kondisi normal:
         * $membershipPlan berupa model MembershipPlan.
         *
         * Fallback:
         * jika binding belum berjalan, nilainya dapat berupa ID.
         */
        $membershipPlanId =
            $membershipPlan instanceof MembershipPlan
                ? $membershipPlan->getKey()
                : $membershipPlan;

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'slug' => [
                'required',
                'string',
                'max:120',
                'alpha_dash',

                /**
                 * Slug harus unik, tetapi slug milik paket yang
                 * sedang diedit boleh tetap digunakan.
                 */
                Rule::unique(
                    'membership_plans',
                    'slug'
                )
                    ->ignore(
                        $membershipPlanId
                    ),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'price' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999999',
            ],

            'duration_days' => [
                'required',
                'integer',
                'min:1',
                'max:3650',
            ],

            'badge' => [
                'nullable',
                'string',
                'max:60',
            ],

            'benefits' => [
                'nullable',
                'array',
                'max:20',
            ],

            'benefits.*' => [
                'required',
                'string',
                'max:255',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' =>
                'Nama paket membership wajib diisi.',

            'name.min' =>
                'Nama paket membership minimal terdiri dari 3 karakter.',

            'name.max' =>
                'Nama paket membership maksimal terdiri dari 100 karakter.',

            'slug.required' =>
                'Slug paket membership wajib tersedia.',

            'slug.alpha_dash' =>
                'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',

            'slug.max' =>
                'Slug maksimal terdiri dari 120 karakter.',

            'slug.unique' =>
                'Slug tersebut sudah digunakan oleh paket membership lain.',

            'description.string' =>
                'Deskripsi paket membership harus berupa teks.',

            'description.max' =>
                'Deskripsi paket membership maksimal terdiri dari 1000 karakter.',

            'price.required' =>
                'Harga paket membership wajib diisi.',

            'price.numeric' =>
                'Harga paket membership wajib berupa angka.',

            'price.min' =>
                'Harga paket membership minimal Rp 1.',

            'price.max' =>
                'Harga paket membership terlalu besar.',

            'duration_days.required' =>
                'Durasi membership wajib diisi.',

            'duration_days.integer' =>
                'Durasi membership wajib berupa jumlah hari.',

            'duration_days.min' =>
                'Durasi membership minimal 1 hari.',

            'duration_days.max' =>
                'Durasi membership maksimal 3650 hari.',

            'badge.string' =>
                'Badge paket membership harus berupa teks.',

            'badge.max' =>
                'Badge paket membership maksimal terdiri dari 60 karakter.',

            'benefits.array' =>
                'Format benefit paket membership tidak valid.',

            'benefits.max' =>
                'Benefit paket membership maksimal terdiri dari 20 item.',

            'benefits.*.required' =>
                'Benefit paket membership tidak boleh kosong.',

            'benefits.*.string' =>
                'Benefit paket membership harus berupa teks.',

            'benefits.*.max' =>
                'Setiap benefit maksimal terdiri dari 255 karakter.',

            'is_featured.required' =>
                'Status paket unggulan wajib tersedia.',

            'is_featured.boolean' =>
                'Status paket unggulan tidak valid.',

            'is_active.required' =>
                'Status aktif paket wajib tersedia.',

            'is_active.boolean' =>
                'Status aktif paket tidak valid.',

            'sort_order.required' =>
                'Urutan tampilan paket wajib tersedia.',

            'sort_order.integer' =>
                'Urutan tampilan paket wajib berupa angka bulat.',

            'sort_order.min' =>
                'Urutan tampilan paket minimal bernilai 0.',

            'sort_order.max' =>
                'Urutan tampilan paket maksimal bernilai 9999.',
        ];
    }

    /**
     * Nama atribut yang lebih mudah dibaca ketika validasi gagal.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' =>
                'nama paket',

            'slug' =>
                'slug',

            'description' =>
                'deskripsi',

            'price' =>
                'harga',

            'duration_days' =>
                'durasi',

            'badge' =>
                'badge',

            'benefits' =>
                'benefit',

            'is_featured' =>
                'status unggulan',

            'is_active' =>
                'status aktif',

            'sort_order' =>
                'urutan tampilan',
        ];
    }
}
