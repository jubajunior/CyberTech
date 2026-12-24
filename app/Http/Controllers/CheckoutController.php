<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function buyNow(Request $request, Product $product): RedirectResponse
    {
        $this->ensureGuestOrCustomer();

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless($product->is_active, 404);
        $quantity = $validated['quantity'] ?? 1;
        abort_if($quantity > $product->stock, 422, 'Not enough stock.');

        $request->session()->put('cart', [$product->id => $quantity]);
        $request->session()->forget('coupon_code');

        return redirect()->route('checkout.create');
    }

    public function create(): View|RedirectResponse
    {
        $this->ensureGuestOrCustomer();

        $cart = $this->cartItems();
        if ($cart === []) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        $coupon = app(CouponController::class)->forCode(session('coupon_code'));
        $subtotal = array_sum(array_column($cart, 'subtotal'));
        $couponController = app(CouponController::class);
        if ($coupon && ! $couponController->isValid($coupon, (float) $subtotal)) {
            $coupon = null;
            session()->forget('coupon_code');
        }
        $discount = $coupon ? $couponController->discount($coupon, (float) $subtotal) : 0;

        $locationOptions = config('bangladesh_locations');
        foreach ($locationOptions as &$division) {
            foreach ($division['districts'] as $districtKey => &$district) {
                $district['upazilas'] = config("bangladesh_upazilas.{$districtKey}", []);
            }
            unset($district);
        }
        unset($division);

        return view('checkout.create', [
            'cart' => $cart,
            'coupon' => $coupon,
            'discount' => $discount,
            'locationOptions' => $locationOptions,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureGuestOrCustomer();

        $division = $request->string('division')->toString();
        $districts = config("bangladesh_locations.{$division}.districts", []);
        $district = $request->string('district')->toString();
        $upazilas = config("bangladesh_upazilas.{$district}", []);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'division' => ['required', 'string', Rule::in(array_keys(config('bangladesh_locations', [])))],
            'district' => ['required', 'string', Rule::in(array_keys($districts))],
            'area_name' => ['required', 'string', Rule::in($upazilas)],
            'house_street' => ['required', 'string', 'max:255'],
            'payment_method' => [
                'required',
                Rule::in(['cod', 'bangla_qr', 'bank', 'bkash', 'nagad']),
            ],
        ]);

        $cart = $this->cartItems();
        if ($cart === []) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }
        foreach ($cart as $item) {
            abort_if($item['quantity'] > $item['product']->stock, 422, 'An item in your cart has insufficient stock.');
        }

        $subtotal = array_sum(array_column($cart, 'subtotal'));
        $shipping = 100;
        $couponController = app(CouponController::class);
        $coupon = $couponController->forCode($request->session()->get('coupon_code'));
        if ($coupon && ! $couponController->isValid($coupon, (float) $subtotal)) {
            $coupon = null;
            $request->session()->forget('coupon_code');
        }
        $discount = $coupon ? $couponController->discount($coupon, (float) $subtotal) : 0;
        $shippingAddress = implode(', ', [
            $validated['house_street'],
            $validated['area_name'],
            $validated['district'],
            $validated['division'],
        ]);

        $order = DB::transaction(function () use ($validated, $shippingAddress, $cart, $subtotal, $shipping, $discount, $coupon, $request) {
            $order = Order::create([
                ...$validated,
                'customer_email' => null,
                'shipping_address' => $shippingAddress,
                'user_id' => $request->user()?->id,
                'number' => 'CT-'.strtoupper(Str::random(8)),
                'status' => 'pending',
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'coupon_code' => $coupon?->code,
                'discount' => $discount,
                'total' => max(0, $subtotal - $discount) + $shipping,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'unit_price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
                $item['product']->decrement('stock', $item['quantity']);
            }
            if ($coupon) {
                $coupon->increment('used_count');
            }

            return $order;
        });

        $request->session()->forget('cart');
        $request->session()->forget('coupon_code');
        $request->session()->put('checkout_order_id', $order->id);

        return redirect()->route('checkout.success', $order)->with('status', 'Order placed successfully.');
    }

    public function success(Order $order): View
    {
        $ownsOrder = auth()->check() && (int) auth()->id() === (int) $order->user_id;
        abort_unless($ownsOrder || session('checkout_order_id') === $order->id, 404);

        return view('checkout.success', ['order' => $order->load('items')]);
    }

    private function cartItems(): array
    {
        $cart = request()->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return $products->map(fn (Product $product) => [
            'product' => $product,
            'quantity' => (int) $cart[$product->id],
            'subtotal' => (float) $product->price * (int) $cart[$product->id],
        ])->values()->all();
    }

    private function ensureGuestOrCustomer(): void
    {
        abort_if(
            auth()->check() && auth()->user()->role !== UserRole::Customer,
            403,
            'Only customer accounts can place orders.',
        );
    }
}
