<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    private const CASH_ON_DELIVERY_CODE = 'cod';

    private const ADVANCE_PAYMENT_MESSAGE = 'Cash on delivery is unavailable because your cart contains an item that requires advance payment.';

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

        $requiresAdvancePayment = $this->cartRequiresAdvancePayment($cart);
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

        $paymentMethodsQuery = PaymentMethod::query()
            ->with('qrImage:id,payment_method_id')
            ->where('is_active', true);
        if ($requiresAdvancePayment) {
            $paymentMethodsQuery->where('code', '!=', self::CASH_ON_DELIVERY_CODE);
        }

        return view('checkout.create', [
            'cart' => $cart,
            'coupon' => $coupon,
            'discount' => $discount,
            'locationOptions' => $locationOptions,
            'paymentMethods' => $paymentMethodsQuery
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'requiresAdvancePayment' => $requiresAdvancePayment,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureGuestOrCustomer();

        $cart = $this->cartItems();
        $requiresAdvancePayment = $this->cartRequiresAdvancePayment($cart);
        $division = $request->string('division')->toString();
        $districts = config("bangladesh_locations.{$division}.districts", []);
        $district = $request->string('district')->toString();
        $upazilas = config("bangladesh_upazilas.{$district}", []);
        $paymentMethod = PaymentMethod::query()
            ->where('code', $request->input('payment_method'))
            ->where('is_active', true)
            ->first();
        $paymentProofRules = $paymentMethod?->requires_proof
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
            : ['prohibited'];
        $paymentMethodRules = [
            'required',
            Rule::exists('payment_methods', 'code')->where('is_active', true),
        ];
        if ($requiresAdvancePayment) {
            $paymentMethodRules[] = Rule::notIn([self::CASH_ON_DELIVERY_CODE]);
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'division' => ['required', 'string', Rule::in(array_keys(config('bangladesh_locations', [])))],
            'district' => ['required', 'string', Rule::in(array_keys($districts))],
            'area_name' => ['required', 'string', Rule::in($upazilas)],
            'house_street' => ['required', 'string', 'max:255'],
            'payment_method' => $paymentMethodRules,
            'payment_proof' => $paymentProofRules,
        ], [
            'payment_method.not_in' => __(self::ADVANCE_PAYMENT_MESSAGE),
        ]);

        $paymentProof = $validated['payment_proof'] ?? null;
        unset($validated['payment_proof']);
        $paymentProofData = $paymentProof?->get();
        $paymentProofMimeType = $paymentProof?->getMimeType();
        if ($paymentProof !== null && (! is_string($paymentProofData) || ! is_string($paymentProofMimeType))) {
            throw new RuntimeException('Unable to read the payment proof image.');
        }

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
        $shippingAddress = implode(', ', [
            $validated['house_street'],
            $validated['area_name'],
            $validated['district'],
            $validated['division'],
        ]);

        $order = DB::transaction(function () use (
            $validated,
            $shippingAddress,
            $cart,
            $shipping,
            $coupon,
            $couponController,
            $request,
            $paymentProofData,
            $paymentProofMimeType,
        ): Order {
            $lockedProducts = Product::query()
                ->whereKey(array_map(fn (array $item): int => $item['product']->id, $cart))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart as $item) {
                $lockedProduct = $lockedProducts->get($item['product']->id);
                abort_if($lockedProduct === null || $item['quantity'] > $lockedProduct->stock, 422, 'An item in your cart has insufficient stock.');
            }
            if (
                $validated['payment_method'] === self::CASH_ON_DELIVERY_CODE
                && $lockedProducts->contains(fn (Product $product): bool => $product->requires_advance_payment)
            ) {
                throw ValidationException::withMessages([
                    'payment_method' => __(self::ADVANCE_PAYMENT_MESSAGE),
                ]);
            }

            $subtotal = array_sum(array_map(
                fn (array $item): float => (float) $lockedProducts->get($item['product']->id)->price * $item['quantity'],
                $cart,
            ));
            $validCoupon = $coupon && $couponController->isValid($coupon, $subtotal) ? $coupon : null;
            $discount = $validCoupon ? $couponController->discount($validCoupon, $subtotal) : 0;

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
                'coupon_code' => $validCoupon?->code,
                'discount' => $discount,
                'total' => max(0, $subtotal - $discount) + $shipping,
            ]);

            if ($paymentProofData !== null && $paymentProofMimeType !== null) {
                $order->paymentProof()->create([
                    'mime_type' => $paymentProofMimeType,
                    'file_data' => $paymentProofData,
                ]);
            }

            foreach ($cart as $item) {
                $lockedProduct = $lockedProducts->get($item['product']->id);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $lockedProduct->id,
                    'product_name' => $lockedProduct->name,
                    'unit_price' => $lockedProduct->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => (float) $lockedProduct->price * $item['quantity'],
                ]);
                $lockedProduct->decrement('stock', $item['quantity']);
            }
            if ($validCoupon) {
                $validCoupon->increment('used_count');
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

        $order->load('items')->loadCount('paymentProof');

        return view('checkout.success', ['order' => $order]);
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

    private function cartRequiresAdvancePayment(array $cart): bool
    {
        foreach ($cart as $item) {
            if ($item['product']->requires_advance_payment) {
                return true;
            }
        }

        return false;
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
