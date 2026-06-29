<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('media.upload') === true;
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
            'file' => [
                'required',
                'file',
                'max:51200',
                'mimes:jpg,jpeg,png,webp,gif,svg,pdf,mp4,webm,doc,docx,xls,xlsx,csv,txt',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'File wajib dipilih.',
            'file.max' => 'Ukuran file maksimal 50 MB.',
            'file.mimes' => 'Format file belum didukung oleh media manager.',
        ];
    }
}
