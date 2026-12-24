<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        return view('admin.coupons.index', ['coupons' => Coupon::latest()->paginate(20)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:coupons,code'],
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:0'],
            'minimum_order' => ['nullable', 'numeric', 'min:0'],
            'maximum_discount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active');
        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')->with('status', 'Coupon created.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('status', 'Coupon deleted.');
    }

    public function apply(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate(['code' => ['required', 'string', 'max:50']]);
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($validated['code'])])->first();
        $subtotal = $this->cartSubtotal($request);

        if (! $coupon || ! $this->isValid($coupon, $subtotal)) {
            $request->session()->forget('coupon_code');

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Coupon is invalid or not applicable.',
                ], 422);
            }

            return back()->withErrors(['code' => 'Coupon is invalid or not applicable.']);
        }

        $request->session()->put('coupon_code', $coupon->code);

        if ($request->expectsJson()) {
            $discount = $this->discount($coupon, $subtotal);

            return response()->json([
                'code' => $coupon->code,
                'discount' => $discount,
                'subtotal' => $subtotal,
                'total' => max(0, $subtotal - $discount) + 100,
            ]);
        }

        return back()->with('status', 'Coupon applied.');
    }

    public function remove(Request $request): RedirectResponse|JsonResponse
    {
        $request->session()->forget('coupon_code');

        if ($request->expectsJson()) {
            $subtotal = $this->cartSubtotal($request);

            return response()->json([
                'subtotal' => $this->cartSubtotal($request),
                'discount' => 0,
                'total' => $subtotal + 100,
            ]);
        }

        return back()->with('status', 'Coupon removed.');
    }

    public function discount(Coupon $coupon, float $subtotal): float
    {
        $discount = $coupon->type === 'percentage'
            ? $subtotal * ((float) $coupon->value / 100)
            : (float) $coupon->value;

        if ($coupon->maximum_discount !== null) {
            $discount = min($discount, (float) $coupon->maximum_discount);
        }

        return round(min($discount, $subtotal), 2);
    }

    public function forCode(?string $code): ?Coupon
    {
        if (! $code) {
            return null;
        }

        return Coupon::whereRaw('UPPER(code) = ?', [strtoupper($code)])->first();
    }

    public function isValid(Coupon $coupon, float $subtotal): bool
    {
        return $coupon->is_active
            && $subtotal >= (float) $coupon->minimum_order
            && ($coupon->usage_limit === null || $coupon->used_count < $coupon->usage_limit)
            && ($coupon->starts_at === null || now()->gte($coupon->starts_at))
            && ($coupon->expires_at === null || now()->lte($coupon->expires_at));
    }

    private function cartSubtotal(Request $request): float
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return (float) $products->sum(fn ($product) => (float) $product->price * (int) $cart[$product->id]);
    }
}
