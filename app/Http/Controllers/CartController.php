<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\SoftService;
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
        if ($request->user() && $request->user()->role !== UserRole::Customer) {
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

    public function storeService(Request $request, SoftService $softService): RedirectResponse
    {
        if ($request->user() && $request->user()->role !== UserRole::Customer) {
            abort(403, 'Only customer accounts can place orders.');
        }

        abort_unless($softService->is_active, 404);

        $cart = $request->session()->get('cart', []);
        $key = 'service:'.$softService->id;
        $cart[$key] = 1;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Digital service added to cart.');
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

    public function destroyService(Request $request, SoftService $softService): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart['service:'.$softService->id]);
        $request->session()->put('cart', $cart);
        $request->session()->forget('service_requirements.'.$softService->id);

        return redirect()->route('cart.index')->with('status', 'Digital service removed.');
    }

    private function cartItems(): array
    {
        $cart = request()->session()->get('cart', []);
        $productIds = array_values(array_filter(array_keys($cart), fn ($key): bool => is_int($key) || ctype_digit((string) $key)));
        $serviceIds = [];

        foreach (array_keys($cart) as $key) {
            if (str_starts_with((string) $key, 'service:')) {
                $serviceIds[] = (int) substr((string) $key, 8);
            }
        }

        $items = [];
        $products = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');
        foreach ($products as $product) {
            $items[] = [
                'product' => $product,
                'service' => null,
                'quantity' => (int) $cart[$product->id],
                'subtotal' => (float) $product->price * (int) $cart[$product->id],
            ];
        }

        $services = SoftService::with(['requirements', 'media'])->whereIn('id', $serviceIds)->get()->keyBy('id');
        foreach ($services as $service) {
            $items[] = [
                'product' => null,
                'service' => $service,
                'quantity' => 1,
                'subtotal' => (float) ($service->price ?? 0),
            ];
        }

        return $items;
    }
}
