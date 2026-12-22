<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('cart.index', ['cart' => $this->cartItems()]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if (! $request->user()) {
            $request->session()->put('cart.add_after_login', [
                'product_id' => $product->id,
                'quantity' => (int) ($request->input('quantity', 1)),
            ]);

            return redirect()->guest(route('login'));
        }

        if ($request->user()->role !== UserRole::Customer) {
            abort(403, 'Only customer accounts can place orders.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless($product->is_active, 404);
        $quantity = $validated['quantity'] ?? 1;
        abort_if($quantity > $product->stock, 422, 'Not enough stock.');

        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = min(99, ($cart[$product->id] ?? 0) + $quantity);
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Added to cart.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = $request->session()->get('cart', []);

        abort_if($validated['quantity'] > $product->stock, 422, 'Not enough stock.');
        $cart[$product->id] = $validated['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Cart updated.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Item removed.');
    }

    private function cartItems(): array
    {
        $cart = request()->session()->get('cart', []);
        $products = Product::with('category')->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return $products->map(fn (Product $product) => [
            'product' => $product,
            'quantity' => (int) $cart[$product->id],
            'subtotal' => (float) $product->price * (int) $cart[$product->id],
        ])->values()->all();
    }
}
