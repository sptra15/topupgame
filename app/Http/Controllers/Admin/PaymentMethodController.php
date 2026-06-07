<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentMethodRequest;
use App\Http\Requests\Admin\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    /**
     * Menampilkan daftar metode pembayaran.
     */
    public function index(
        Request $request
    ): View {
        $paymentMethods = PaymentMethod::query()
            ->when(
                $request->filled('search'),
                function ($query) use ($request): void {
                    $keyword = trim(
                        $request->string('search')->toString()
                    );

                    $query->where(function ($query) use ($keyword): void {
                        $query
                            ->where('code', 'ilike', "%{$keyword}%")
                            ->orWhere('name', 'ilike', "%{$keyword}%")
                            ->orWhere('provider', 'ilike', "%{$keyword}%")
                            ->orWhere('provider_code', 'ilike', "%{$keyword}%");
                    });
                }
            )
            ->when(
                $request->filled('group_name'),
                function ($query) use ($request): void {
                    $query->where(
                        'group_name',
                        $request->string('group_name')->toString()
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
            ->orderByDesc('is_recommended')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => PaymentMethod::query()->count(),

            'active' => PaymentMethod::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => PaymentMethod::query()
                ->where('is_active', false)
                ->count(),

            'recommended' => PaymentMethod::query()
                ->where('is_recommended', true)
                ->count(),
        ];

        return view('pages.admin.payments.index', [
            'title' => 'Payment Methods - IBAYSTORE',
            'paymentMethods' => $paymentMethods,
            'stats' => $stats,
        ]);
    }

    /**
     * Menyimpan metode pembayaran baru.
     */
    public function store(
        StorePaymentMethodRequest $request
    ): RedirectResponse {
        PaymentMethod::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Metode pembayaran berhasil ditambahkan.'
            );
    }

    /**
     * Memperbarui metode pembayaran.
     */
    public function update(
        UpdatePaymentMethodRequest $request,
        PaymentMethod $paymentMethod
    ): RedirectResponse {
        $paymentMethod->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.payments.index')
            ->with(
                'success',
                'Metode pembayaran berhasil diperbarui.'
            );
    }

    /**
     * Mengaktifkan atau menonaktifkan metode pembayaran.
     */
    public function toggle(
        PaymentMethod $paymentMethod
    ): RedirectResponse {
        $paymentMethod->update([
            'is_active' => ! $paymentMethod->is_active,
        ]);

        return back()->with(
            'success',
            'Status metode pembayaran berhasil diperbarui.'
        );
    }

    /**
     * Menghapus metode pembayaran menggunakan soft delete.
     */
    public function destroy(
        PaymentMethod $paymentMethod
    ): RedirectResponse {
        $paymentMethod->delete();

        return back()->with(
            'success',
            'Metode pembayaran berhasil dihapus.'
        );
    }
}
