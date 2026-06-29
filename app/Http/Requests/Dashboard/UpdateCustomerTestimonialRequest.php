<?php

namespace App\Http\Requests\Dashboard;

use App\Models\CustomerTestimonial;
use App\Models\Transaction;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $transaction = $this->route('transaction');
        $user = $this->user();

        if (! $transaction instanceof Transaction || $user === null) {
            return false;
        }

        $testimonial = $transaction->testimonial;

        return (int) $transaction->user_id === (int) $user->id
            && $testimonial instanceof CustomerTestimonial
            && in_array($testimonial->status, [
                CustomerTestimonial::STATUS_PENDING,
                CustomerTestimonial::STATUS_REJECTED,
                CustomerTestimonial::STATUS_HIDDEN,
            ], true);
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
}
