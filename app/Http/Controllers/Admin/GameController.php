<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGameRequest;
use App\Http\Requests\Admin\UpdateGameRequest;
use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    /**
     * Menampilkan daftar game.
     */
    public function index(Request $request): View
    {
        $games = Game::query()
            ->with('category')
            ->withCount('products')
            ->when(
                $request->filled('search'),
                function ($query) use ($request): void {
                    $keyword = trim(
                        $request->string('search')->toString()
                    );

                    $query->where(function ($query) use ($keyword): void {
                        $query
                            ->where('name', 'ilike', "%{$keyword}%")
                            ->orWhere('slug', 'ilike', "%{$keyword}%")
                            ->orWhere('publisher', 'ilike', "%{$keyword}%");
                    });
                }
            )
            ->when(
                $request->filled('category_id'),
                function ($query) use ($request): void {
                    $query->where(
                        'category_id',
                        $request->integer('category_id')
                    );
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
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => Game::query()->count(),

            'active' => Game::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => Game::query()
                ->where('is_active', false)
                ->count(),

            'featured' => Game::query()
                ->where('is_featured', true)
                ->count(),
        ];

        return view('pages.admin.games.index', [
            'title' => 'Game Management - IBAYSTORE',
            'games' => $games,
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    /**
     * Menyimpan game baru.
     */
    public function store(
        StoreGameRequest $request
    ): RedirectResponse {
        Game::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.games.index')
            ->with(
                'success',
                'Game berhasil ditambahkan.'
            );
    }

    /**
     * Memperbarui game.
     */
    public function update(
        UpdateGameRequest $request,
        Game $game
    ): RedirectResponse {
        $game->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.games.index')
            ->with(
                'success',
                'Game berhasil diperbarui.'
            );
    }

    /**
     * Mengaktifkan atau menonaktifkan game.
     */
    public function toggle(
        Game $game
    ): RedirectResponse {
        $game->update([
            'is_active' => ! $game->is_active,
        ]);

        return back()->with(
            'success',
            'Status game berhasil diperbarui.'
        );
    }

    /**
     * Menghapus game apabila belum memiliki produk.
     */
    public function destroy(
        Game $game
    ): RedirectResponse {
        if ($game->products()->exists()) {
            return back()->with(
                'error',
                'Game tidak dapat dihapus karena masih memiliki produk top up.'
            );
        }

        $game->delete();

        return back()->with(
            'success',
            'Game berhasil dihapus.'
        );
    }
}
