<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductReviewController extends Controller
{
    public function adminIndex(): View
    {
        return view('admin.reviews.index', [
            'reviews' => ProductReview::with(['product', 'user'])->latest()->paginate(20),
        ]);
    }

    public function approve(ProductReview $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);

        return back()->with('status', 'Review approved.');
    }

    public function destroy(ProductReview $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Review deleted.');
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $eligible = Order::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'delivered')
            ->whereHas('items', fn (Builder $query) => $query->where('product_id', $product->id))
            ->exists();

        if (! $eligible) {
            throw ValidationException::withMessages([
                'rating' => 'You can review this product only after your delivered order includes it.',
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:120'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        ProductReview::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            [...$validated, 'is_approved' => false],
        );

        return back()->with('status', 'Review submitted and awaiting approval.');
    }
}
