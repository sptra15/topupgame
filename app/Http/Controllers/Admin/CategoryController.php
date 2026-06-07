<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('games')
            ->when(
                $request->filled('search'),
                function ($query) use ($request): void {
                    $keyword = trim(
                        $request->string('search')->toString()
                    );

                    $query->where(function ($query) use ($keyword): void {
                        $query
                            ->where('name', 'ilike', "%{$keyword}%")
                            ->orWhere('slug', 'ilike', "%{$keyword}%");
                    });
                }
            )
            ->when(
                $request->filled('status'),
                function ($query) use ($request): void {
                    $query->where(
                        'is_active',
                        $request->string('status')->toString() === 'active'
                    );
                }
            )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => Category::query()->count(),

            'active' => Category::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => Category::query()
                ->where('is_active', false)
                ->count(),
        ];

        return view('pages.admin.categories.index', [
            'title' => 'Category Management - IBAYSTORE',
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(
        StoreCategoryRequest $request
    ): RedirectResponse {
        Category::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Kategori berhasil ditambahkan.'
            );
    }

    /**
     * Memperbarui kategori.
     */
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): RedirectResponse {
        $category->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }

    /**
     * Mengaktifkan atau menonaktifkan kategori.
     */
    public function toggle(
        Category $category
    ): RedirectResponse {
        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        return back()->with(
            'success',
            'Status kategori berhasil diperbarui.'
        );
    }

    /**
     * Menghapus kategori apabila belum digunakan.
     */
    public function destroy(
        Category $category
    ): RedirectResponse {
        if ($category->games()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh game.'
            );
        }

        $category->delete();

        return back()->with(
            'success',
            'Kategori berhasil dihapus.'
        );
    }
}
