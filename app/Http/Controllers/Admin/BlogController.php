<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blog::query()
            ->with([
                'category',
                'author',
            ])
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $keyword = trim($request->string('search')->toString());

                $query->where(function (Builder $query) use ($keyword): void {
                    $query
                        ->where('title', 'ilike', "%{$keyword}%")
                        ->orWhere('slug', 'ilike', "%{$keyword}%")
                        ->orWhere('excerpt', 'ilike', "%{$keyword}%")
                        ->orWhere('content', 'ilike', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), function (Builder $query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('type'), function (Builder $query) use ($request): void {
                $query->where('type', $request->string('type')->toString());
            })
            ->when($request->filled('category'), function (Builder $query) use ($request): void {
                $query->where('blog_category_id', $request->integer('category'));
            });

        $blogs = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $categories = BlogCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => Blog::query()->count(),
            'published' => Blog::query()->where('status', Blog::STATUS_PUBLISHED)->count(),
            'draft' => Blog::query()->where('status', Blog::STATUS_DRAFT)->count(),
            'featured' => Blog::query()->where('is_featured', true)->count(),
        ];

        return view('pages.admin.blogs.index', [
            'blogs' => $blogs,
            'categories' => $categories,
            'stats' => $stats,
            'types' => $this->types(),
            'statuses' => $this->statuses(),
            'title' => 'Blog & News',
        ]);
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $payload = $this->normalizePayload(
            payload: $request->validated(),
            userId: $request->user()?->id
        );

        Blog::query()->create($payload);

        return back()->with('success', 'Artikel berhasil dibuat.');
    }

    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        $payload = $this->normalizePayload(
            payload: $request->validated(),
            userId: $blog->author_id
        );

        $blog->update($payload);

        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        abort_unless(request()->user()?->can('blogs.delete'), 403);

        $blog->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function normalizePayload(array $payload, ?int $userId): array
    {
        if (($payload['status'] ?? null) === Blog::STATUS_PUBLISHED && blank($payload['published_at'] ?? null)) {
            $payload['published_at'] = now();
        }

        if (($payload['status'] ?? null) !== Blog::STATUS_SCHEDULED) {
            $payload['scheduled_at'] = null;
        }

        if (($payload['status'] ?? null) === Blog::STATUS_SCHEDULED && filled($payload['scheduled_at'] ?? null)) {
            $payload['published_at'] = null;
        }

        $payload['author_id'] = $userId;
        $payload['is_featured'] = (bool) ($payload['is_featured'] ?? false);
        $payload['is_public'] = (bool) ($payload['is_public'] ?? false);

        return $payload;
    }

    /**
     * @return array<string, string>
     */
    private function types(): array
    {
        return [
            Blog::TYPE_NEWS => 'News',
            Blog::TYPE_TUTORIAL => 'Tutorial',
            Blog::TYPE_PROMO => 'Promo',
            Blog::TYPE_ANNOUNCEMENT => 'Announcement',
            Blog::TYPE_UPDATE => 'Update',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function statuses(): array
    {
        return [
            Blog::STATUS_DRAFT => 'Draft',
            Blog::STATUS_PUBLISHED => 'Published',
            Blog::STATUS_SCHEDULED => 'Scheduled',
            Blog::STATUS_ARCHIVED => 'Archived',
        ];
    }
}
