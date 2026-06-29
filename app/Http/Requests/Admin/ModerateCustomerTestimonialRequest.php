<?php

namespace App\Http\Requests\Admin;

use App\Models\CustomerTestimonial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModerateCustomerTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('testimonials.moderate') === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'rating' => (int) $this->input('rating', 5),
            'is_featured' => $this->boolean('is_featured'),
            'show_on_homepage' => $this->boolean('show_on_homepage'),
            'show_on_game' => $this->boolean('show_on_game'),
            'show_on_product' => $this->boolean('show_on_product'),
            'display_order' => (int) $this->input('display_order', 0),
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

            'status' => [
                'required',
                Rule::in(CustomerTestimonial::STATUSES),
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'show_on_homepage' => [
                'required',
                'boolean',
            ],

            'show_on_game' => [
                'required',
                'boolean',
            ],

            'show_on_product' => [
                'required',
                'boolean',
            ],

            'display_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],

            'admin_note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
