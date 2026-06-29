<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('media.update') === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'media_folder_id' => [
                'nullable',
                'integer',
                'exists:media_folders,id',
            ],
            'title' => [
                'nullable',
                'string',
                'max:180',
            ],
            'alt_text' => [
                'nullable',
                'string',
                'max:255',
            ],
            'is_used' => [
                'nullable',
                'boolean',
            ],
        ];
    }
}
