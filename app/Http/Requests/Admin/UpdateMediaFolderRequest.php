<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaFolderRequest extends FormRequest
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
        $folderId = $this->route('mediaFolder')?->id;

        return [
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('media_folders', 'id')->whereNot('id', $folderId),
            ],
            'name' => [
                'required',
                'string',
                'max:120',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:999999',
            ],
        ];
    }
}
