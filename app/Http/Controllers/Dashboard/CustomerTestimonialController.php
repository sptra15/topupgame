<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreCustomerTestimonialRequest;
use App\Http\Requests\Dashboard\UpdateCustomerTestimonialRequest;
use App\Models\CustomerTestimonial;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;

class CustomerTestimonialController extends Controller
{
    public function store(
        StoreCustomerTestimonialRequest $request,
        Transaction $transaction
    ): RedirectResponse {
        $transaction->load([
            'game',
            'product',
            'user',
        ]);

        CustomerTestimonial::query()->create([
            'transaction_id' => $transaction->id,
            'user_id' => $transaction->user_id,
            'game_id' => $transaction->game_id,
            'product_id' => $transaction->product_id,
            'rating' => $request->integer('rating'),
            'customer_name' => $request->string('customer_name')->toString(),
            'show_customer_name' => $request->boolean('show_customer_name'),
            'title' => $request->string('title')->toString(),
            'message' => $request->string('message')->toString(),
            'status' => CustomerTestimonial::STATUS_PENDING,
            'is_featured' => false,
            'show_on_homepage' => false,
            'show_on_game' => false,
            'show_on_product' => false,
            'display_order' => 0,
        ]);

        return back()->with(
            'success',
            'Testimoni berhasil dikirim dan menunggu persetujuan admin.'
        );
    }

    public function update(
        UpdateCustomerTestimonialRequest $request,
        Transaction $transaction
    ): RedirectResponse {
        $testimonial = $transaction->testimonial;

        abort_unless(
            $testimonial instanceof CustomerTestimonial,
            404
        );

        $testimonial->update([
            'rating' => $request->integer('rating'),
            'customer_name' => $request->string('customer_name')->toString(),
            'show_customer_name' => $request->boolean('show_customer_name'),
            'title' => $request->string('title')->toString(),
            'message' => $request->string('message')->toString(),
            'status' => CustomerTestimonial::STATUS_PENDING,
            'admin_note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'published_at' => null,
            'is_featured' => false,
            'show_on_homepage' => false,
            'show_on_game' => false,
            'show_on_product' => false,
        ]);

        return back()->with(
            'success',
            'Testimoni berhasil diperbarui dan dikirim ulang untuk moderasi admin.'
        );
    }

    public function destroy(
        Transaction $transaction
    ): RedirectResponse {
        abort_unless(
            (int) $transaction->user_id === (int) request()->user()?->id,
            404
        );

        $testimonial = $transaction->testimonial;

        abort_unless(
            $testimonial instanceof CustomerTestimonial,
            404
        );

        $testimonial->delete();

        return back()->with(
            'success',
            'Testimoni berhasil dihapus.'
        );
    }
}
