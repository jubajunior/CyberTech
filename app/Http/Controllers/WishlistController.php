<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        return view('wishlist.index', [
            'items' => WishlistItem::with('product.category')
                ->where('user_id', auth()->id())
                ->latest()
                ->get(),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $item = WishlistItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->delete();
            $message = 'Removed from wishlist.';
        } else {
            WishlistItem::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ]);
            $message = 'Added to wishlist.';
        }

        return back()->with('status', $message);
    }

    public function destroy(Request $request, WishlistItem $wishlistItem): RedirectResponse
    {
        abort_unless($wishlistItem->user_id === $request->user()->id, 403);
        $wishlistItem->delete();

        return back()->with('status', 'Removed from wishlist.');
    }
}
