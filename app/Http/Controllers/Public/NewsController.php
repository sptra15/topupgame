<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blog::query()
            ->with([
                'category',
                'author',
            ])
            ->published()
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $keyword = trim($request->string('search')->toString());

                $query->where(function (Builder $query) use ($keyword): void {
                    $query
                        ->where('title', 'ilike', "%{$keyword}%")
                        ->orWhere('excerpt', 'ilike', "%{$keyword}%")
                        ->orWhere('content', 'ilike', "%{$keyword}%");
                });
            })
            ->when($request->filled('category'), function (Builder $query) use ($request): void {
                $query->whereHas('category', function (Builder $query) use ($request): void {
                    $query->where('slug', $request->string('category')->toString());
                });
            })
            ->when($request->filled('type'), function (Builder $query) use ($request): void {
                $query->where('type', $request->string('type')->toString());
            });

        $featuredBlog = Blog::query()
            ->with([
                'category',
                'author',
            ])
            ->published()
            ->featured()
            ->latest('published_at')
            ->first();

        $featuredBlogs = Blog::query()
            ->with([
                'category',
                'author',
            ])
            ->published()
            ->when($featuredBlog, function (Builder $query) use ($featuredBlog): void {
                $query->where('id', '!=', $featuredBlog->id);
            })
            ->latest('published_at')
            ->limit(3)
            ->get();

        $blogs = $query
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = BlogCategory::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('pages.public.news', [
            'featuredBlog' => $featuredBlog,
            'featuredBlogs' => $featuredBlogs,
            'blogs' => $blogs,
            'categories' => $categories,
            'title' => 'News & Updates',
        ]);
    }

    public function show(Blog $blog): View
    {
        abort_unless(
            $blog->status === Blog::STATUS_PUBLISHED &&
            $blog->is_public &&
            ($blog->published_at === null || $blog->published_at->lte(now())),
            404
        );

        $blog->load([
            'category',
            'author',
        ]);

        $blog->incrementViews();

        $relatedBlogs = Blog::query()
            ->with([
                'category',
            ])
            ->published()
            ->where('id', '!=', $blog->id)
            ->when($blog->blog_category_id, function (Builder $query) use ($blog): void {
                $query->where('blog_category_id', $blog->blog_category_id);
            })
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.public.news-show', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
            'title' => $blog->seo_title ?: $blog->title,
        ]);
    }
}
