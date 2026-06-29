<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaction = $this->route('transaction');
        $user = $this->user();

        if (! $transaction instanceof Transaction || $user === null) {
            return false;
        }

        return (int) $transaction->user_id === (int) $user->id
            && $transaction->isSuccess()
            && ! $transaction->testimonial()->exists();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'rating' => (int) $this->input('rating', 5),
            'show_customer_name' => $this->boolean('show_customer_name'),
        ]);
    }

    public function rules(): array
    {
        return [
            'rating' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],

            'customer_name' => [
                'nullable',
                'string',
                'max:120',
            ],

            'show_customer_name' => [
                'required',
                'boolean',
            ],

            'title' => [
                'nullable',
                'string',
                'max:160',
            ],

            'message' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Rating wajib dipilih.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
            'message.required' => 'Isi testimoni wajib diisi.',
            'message.min' => 'Testimoni minimal 10 karakter.',
            'message.max' => 'Testimoni maksimal 1000 karakter.',
        ];
    }
}
