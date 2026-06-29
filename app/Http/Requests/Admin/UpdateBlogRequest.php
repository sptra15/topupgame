<?php

namespace App\Http\Requests\Admin;

use App\Models\Blog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('blogs.update') === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: $this->input('title')),
            'is_featured' => $this->boolean('is_featured'),
            'is_public' => $this->boolean('is_public'),
            'reading_time_minutes' => (int) ($this->input('reading_time_minutes') ?: 1),
        ]);
    }

    public function rules(): array
    {
        $blogId = $this->route('blog')?->id;

        return [
            'blog_category_id' => [
                'nullable',
                'integer',
                'exists:blog_categories,id',
            ],
            'title' => [
                'required',
                'string',
                'max:180',
            ],
            'slug' => [
                'required',
                'string',
                'max:220',
                Rule::unique('blogs', 'slug')->ignore($blogId),
            ],
            'excerpt' => [
                'nullable',
                'string',
                'max:500',
            ],
            'content' => [
                'required',
                'string',
                'min:10',
            ],
            'type' => [
                'required',
                Rule::in([
                    Blog::TYPE_NEWS,
                    Blog::TYPE_TUTORIAL,
                    Blog::TYPE_PROMO,
                    Blog::TYPE_ANNOUNCEMENT,
                    Blog::TYPE_UPDATE,
                ]),
            ],
            'status' => [
                'required',
                Rule::in([
                    Blog::STATUS_DRAFT,
                    Blog::STATUS_PUBLISHED,
                    Blog::STATUS_SCHEDULED,
                    Blog::STATUS_ARCHIVED,
                ]),
            ],
            'thumbnail_url' => [
                'nullable',
                'string',
                'max:2048',
            ],
            'is_featured' => [
                'required',
                'boolean',
            ],
            'is_public' => [
                'required',
                'boolean',
            ],
            'published_at' => [
                'nullable',
                'date',
            ],
            'scheduled_at' => [
                'nullable',
                'date',
            ],
            'reading_time_minutes' => [
                'required',
                'integer',
                'min:1',
                'max:60',
            ],
            'seo_title' => [
                'nullable',
                'string',
                'max:180',
            ],
            'seo_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'seo_keywords' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }
}
