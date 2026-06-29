<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateCustomerTestimonialRequest;
use App\Models\CustomerTestimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerTestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $query = CustomerTestimonial::query()
            ->with([
                'transaction',
                'user',
                'game',
                'product',
                'reviewer',
            ])
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $keyword = trim($request->string('search')->toString());

                $query->where(function (Builder $query) use ($keyword): void {
                    $query
                        ->where('customer_name', 'ilike', "%{$keyword}%")
                        ->orWhere('title', 'ilike', "%{$keyword}%")
                        ->orWhere('message', 'ilike', "%{$keyword}%")
                        ->orWhereHas('transaction', function (Builder $query) use ($keyword): void {
                            $query->where('invoice_code', 'ilike', "%{$keyword}%");
                        })
                        ->orWhereHas('game', function (Builder $query) use ($keyword): void {
                            $query->where('name', 'ilike', "%{$keyword}%");
                        })
                        ->orWhereHas('product', function (Builder $query) use ($keyword): void {
                            $query->where('name', 'ilike', "%{$keyword}%");
                        })
                        ->orWhereHas('user', function (Builder $query) use ($keyword): void {
                            $query
                                ->where('name', 'ilike', "%{$keyword}%")
                                ->orWhere('email', 'ilike', "%{$keyword}%");
                        });
                });
            })
            ->when($request->filled('status'), function (Builder $query) use ($request): void {
                $query->where('status', $request->string('status')->toString());
            })
            ->when($request->filled('rating'), function (Builder $query) use ($request): void {
                $query->where('rating', $request->integer('rating'));
            })
            ->when($request->filled('display'), function (Builder $query) use ($request): void {
                match ($request->string('display')->toString()) {
                    'homepage' => $query->where('show_on_homepage', true),
                    'game' => $query->where('show_on_game', true),
                    'product' => $query->where('show_on_product', true),
                    'featured' => $query->where('is_featured', true),
                    default => null,
                };
            });

        $testimonials = $query
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('display_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => CustomerTestimonial::query()->count(),
            'pending' => CustomerTestimonial::query()
                ->where('status', CustomerTestimonial::STATUS_PENDING)
                ->count(),
            'approved' => CustomerTestimonial::query()
                ->where('status', CustomerTestimonial::STATUS_APPROVED)
                ->count(),
            'homepage' => CustomerTestimonial::query()
                ->where('show_on_homepage', true)
                ->count(),
        ];

        return view('pages.admin.testimonials.index', [
            'title' => 'Customer Testimonials',
            'testimonials' => $testimonials,
            'stats' => $stats,
            'statuses' => [
                CustomerTestimonial::STATUS_PENDING => 'Pending',
                CustomerTestimonial::STATUS_APPROVED => 'Approved',
                CustomerTestimonial::STATUS_REJECTED => 'Rejected',
                CustomerTestimonial::STATUS_HIDDEN => 'Hidden',
            ],
        ]);
    }

    public function moderate(
        ModerateCustomerTestimonialRequest $request,
        CustomerTestimonial $testimonial
    ): RedirectResponse {
        $payload = $request->validated();

        $isApproved =
            $payload['status'] === CustomerTestimonial::STATUS_APPROVED;

        $testimonial->update([
            'rating' => $payload['rating'],
            'customer_name' => $payload['customer_name'] ?? null,
            'title' => $payload['title'] ?? null,
            'message' => $payload['message'],
            'status' => $payload['status'],
            'is_featured' => $payload['is_featured'],
            'show_on_homepage' => $isApproved && $payload['show_on_homepage'],
            'show_on_game' => $isApproved && $payload['show_on_game'],
            'show_on_product' => $isApproved && $payload['show_on_product'],
            'display_order' => $payload['display_order'],
            'admin_note' => $payload['admin_note'] ?? null,
            'reviewed_by' => $request->user()?->id,
            'reviewed_at' => now(),
            'published_at' => $isApproved
                ? ($testimonial->published_at ?: now())
                : null,
        ]);

        return back()->with(
            'success',
            'Testimoni berhasil diperbarui.'
        );
    }

    public function destroy(CustomerTestimonial $testimonial): RedirectResponse
    {
        abort_unless(
            request()->user()?->can('testimonials.delete'),
            403
        );

        $testimonial->delete();

        return back()->with(
            'success',
            'Testimoni berhasil dihapus.'
        );
    }
}
