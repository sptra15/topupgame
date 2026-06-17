<?php

namespace App\Http\Requests\Admin;

use App\Models\PaymentMethod;
use App\Support\MidtransSnapChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdatePaymentMethodRequest extends FormRequest
{
    /**
     * Route sudah dilindungi middleware permission.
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
        $providerCode = MidtransSnapChannel::normalize(
            $this->input('provider_code')
        );

        $this->merge([
            'code' => Str::lower(
                Str::slug(
                    (string) $this->input('code'),
                    '_'
                )
            ),

            'group_name' => Str::lower(
                trim(
                    (string) $this->input('group_name')
                )
            ),

            'provider' => Str::lower(
                trim(
                    (string) $this->input('provider')
                )
            ),

            'provider_code' => $providerCode !== ''
                ? $providerCode
                : null,

            'fee_type' => Str::lower(
                trim(
                    (string) $this->input('fee_type')
                )
            ),

            'is_recommended' => $this->boolean(
                'is_recommended'
            ),

            'is_active' => $this->boolean(
                'is_active'
            ),
        ]);
    }

    /**
     * Validasi edit metode pembayaran.
     *
     * Rule unique mengabaikan record yang sedang diedit agar admin
     * tetap dapat menyimpan perubahan tanpa mengganti code.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var PaymentMethod|null $paymentMethod */
        $paymentMethod = $this->route(
            'paymentMethod'
        );

        return [
            'code' => [
                'required',
                'string',
                'max:80',
                Rule::unique(
                    'payment_methods',
                    'code'
                )
                    ->ignore(
                        $paymentMethod
                    ),
            ],

            'name' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'group_name' => [
                'required',
                Rule::in([
                    'qris',
                    'ewallet',
                    'virtual_account',
                    'retail',
                    'manual',
                ]),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:30',
            ],

            'provider' => [
                'required',
                Rule::in([
                    'midtrans',
                    'manual',
                ]),
            ],

            'provider_code' => [
                'nullable',
                'string',
                'max:120',
            ],

            'fee_type' => [
                'required',
                Rule::in([
                    'fixed',
                    'percentage',
                ]),
            ],

            'fee_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'min_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'max_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:min_amount',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],

            'is_recommended' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Validasi tambahan setelah rule dasar lolos.
     *
     * Metode Midtrans aktif wajib mempunyai provider_code spesifik
     * yang dapat diarahkan menuju satu channel Snap resmi.
     */
    public function withValidator(
        Validator $validator
    ): void {
        $validator->after(
            function (
                Validator $validator
            ): void {
                $provider = Str::lower(
                    trim(
                        (string) $this->input(
                            'provider'
                        )
                    )
                );

                $providerCode = MidtransSnapChannel::normalize(
                    $this->input(
                        'provider_code'
                    )
                );

                $isActive = $this->boolean(
                    'is_active'
                );

                /**
                 * Metode manual atau metode nonaktif tetap boleh disimpan.
                 *
                 * Contoh:
                 *
                 * - DANA disimpan sebagai referensi tetapi nonaktif
                 * - OVO disimpan sebagai referensi tetapi nonaktif
                 * - manual transfer disimpan tetapi belum digunakan
                 */
                if (
                    $provider !== 'midtrans'
                    ||
                    ! $isActive
                ) {
                    return;
                }

                if (
                    $providerCode === ''
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'provider_code',
                            'Kode provider wajib diisi saat metode Midtrans diaktifkan.'
                        );

                    return;
                }

                /**
                 * Channel generik ditolak agar Snap tidak menampilkan
                 * pilihan metode pembayaran kedua kalinya.
                 */
                if (
                    MidtransSnapChannel::isGeneric(
                        $providerCode
                    )
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'provider_code',
                            'Kode provider Midtrans masih terlalu umum. Gunakan channel spesifik seperti bca_va, bni_va, atau indomaret.'
                        );

                    return;
                }

                if (
                    ! MidtransSnapChannel::supports(
                        $providerCode
                    )
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'provider_code',
                            'Kode provider belum didukung oleh konfigurasi Snap Midtrans IBAYSTORE.'
                        );
                }
            }
        );
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' =>
                'Kode metode pembayaran wajib diisi.',

            'code.unique' =>
                'Kode metode pembayaran sudah digunakan.',

            'code.max' =>
                'Kode maksimal terdiri dari 80 karakter.',

            'name.required' =>
                'Nama metode pembayaran wajib diisi.',

            'name.min' =>
                'Nama minimal terdiri dari 2 karakter.',

            'name.max' =>
                'Nama maksimal terdiri dari 120 karakter.',

            'group_name.required' =>
                'Kelompok pembayaran wajib dipilih.',

            'group_name.in' =>
                'Kelompok pembayaran tidak valid.',

            'description.max' =>
                'Deskripsi maksimal terdiri dari 1000 karakter.',

            'icon.max' =>
                'Icon maksimal terdiri dari 30 karakter.',

            'provider.required' =>
                'Provider pembayaran wajib dipilih.',

            'provider.in' =>
                'Provider pembayaran tidak valid.',

            'provider_code.max' =>
                'Kode provider maksimal terdiri dari 120 karakter.',

            'fee_type.required' =>
                'Jenis biaya admin wajib dipilih.',

            'fee_type.in' =>
                'Jenis biaya admin tidak valid.',

            'fee_amount.required' =>
                'Nominal biaya admin wajib diisi.',

            'fee_amount.numeric' =>
                'Nominal biaya admin harus berupa angka.',

            'fee_amount.min' =>
                'Nominal biaya admin tidak boleh bernilai negatif.',

            'min_amount.numeric' =>
                'Minimal transaksi harus berupa angka.',

            'min_amount.min' =>
                'Minimal transaksi tidak boleh bernilai negatif.',

            'max_amount.numeric' =>
                'Maksimal transaksi harus berupa angka.',

            'max_amount.min' =>
                'Maksimal transaksi tidak boleh bernilai negatif.',

            'max_amount.gte' =>
                'Maksimal transaksi tidak boleh lebih kecil dari minimal transaksi.',

            'sort_order.required' =>
                'Urutan tampil wajib diisi.',

            'sort_order.integer' =>
                'Urutan tampil harus berupa angka.',

            'is_recommended.boolean' =>
                'Nilai rekomendasi tidak valid.',

            'is_active.boolean' =>
                'Status pembayaran tidak valid.',
        ];
    }
}
