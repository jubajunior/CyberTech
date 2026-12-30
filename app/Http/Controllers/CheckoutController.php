<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemRequirement;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\SoftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        $requiresPhysicalDelivery = $this->cartRequiresPhysicalDelivery($cart);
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
            'requiresPhysicalDelivery' => $requiresPhysicalDelivery,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureGuestOrCustomer();

        $cart = $this->cartItems();
        $requiresAdvancePayment = $this->cartRequiresAdvancePayment($cart);
        $requiresPhysicalDelivery = $this->cartRequiresPhysicalDelivery($cart);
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

        $rules = [
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'payment_method' => $paymentMethodRules,
            'payment_proof' => $paymentProofRules,
        ];
        if ($requiresPhysicalDelivery) {
            $rules['division'] = ['required', 'string', Rule::in(array_keys(config('bangladesh_locations', [])))];
            $rules['district'] = ['required', 'string', Rule::in(array_keys($districts))];
            $rules['area_name'] = ['required', 'string', Rule::in($upazilas)];
            $rules['house_street'] = ['required', 'string', 'max:255'];
        }
        foreach ($cart as $item) {
            if ($item['service'] === null) {
                continue;
            }
            foreach ($item['service']->requirements as $requirement) {
                $field = 'requirements.'.$item['service']->id.'.'.$requirement->id;
                $fieldRules = $requirement->is_required ? ['required'] : ['nullable'];
                if ($requirement->field_type === 'file') {
                    $fieldRules[] = 'file';
                    $fieldRules[] = 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,odt,ods,odp';
                    $fieldRules[] = 'max:10240';
                } else {
                    $fieldRules[] = match ($requirement->field_type) {
                        'url' => 'url',
                        'email' => 'email',
                        default => 'string',
                    };
                    $fieldRules[] = 'max:2000';
                }
                $rules[$field] = $fieldRules;
            }
        }

        $validated = $request->validate($rules, [
            'payment_method.not_in' => __(self::ADVANCE_PAYMENT_MESSAGE),
        ]);

        $paymentProof = $validated['payment_proof'] ?? null;
        $requirements = $validated['requirements'] ?? [];
        unset($validated['payment_proof'], $validated['requirements']);
        $paymentProofData = $paymentProof?->get();
        $paymentProofMimeType = $paymentProof?->getMimeType();
        if ($paymentProof !== null && (! is_string($paymentProofData) || ! is_string($paymentProofMimeType))) {
            throw new RuntimeException('Unable to read the payment proof image.');
        }

        if ($cart === []) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }
        foreach ($cart as $item) {
            if ($item['product'] !== null) {
                abort_if($item['quantity'] > $item['product']->stock, 422, 'An item in your cart has insufficient stock.');
            }
        }

        $subtotal = array_sum(array_column($cart, 'subtotal'));
        $shipping = $requiresPhysicalDelivery ? 100 : 0;
        $couponController = app(CouponController::class);
        $coupon = $couponController->forCode($request->session()->get('coupon_code'));
        if ($coupon && ! $couponController->isValid($coupon, (float) $subtotal)) {
            $coupon = null;
            $request->session()->forget('coupon_code');
        }
        $shippingAddress = $requiresPhysicalDelivery
            ? implode(', ', [
                $validated['house_street'],
                $validated['area_name'],
                $validated['district'],
                $validated['division'],
            ])
            : __('Digital service - no physical delivery');

        $storedRequirementPaths = [];
        $transactionCommitted = false;
        try {
            $order = DB::transaction(function () use (
                $validated,
                $requirements,
                $shippingAddress,
                $cart,
                $shipping,
                $coupon,
                $couponController,
                $request,
                $paymentProofData,
                $paymentProofMimeType,
                &$storedRequirementPaths,
            ): Order {
                $productIds = array_values(array_filter(array_map(
                    fn (array $item): ?int => $item['product']?->id,
                    $cart,
                )));
                $lockedProducts = Product::query()
                    ->whereKey($productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cart as $item) {
                    if ($item['product'] !== null) {
                        $lockedProduct = $lockedProducts->get($item['product']->id);
                        abort_if($lockedProduct === null || $item['quantity'] > $lockedProduct->stock, 422, 'An item in your cart has insufficient stock.');
                    }
                }
                if (
                    $validated['payment_method'] === self::CASH_ON_DELIVERY_CODE
                    && (
                        $lockedProducts->contains(fn (Product $product): bool => $product->requires_advance_payment)
                        || collect($cart)->contains(fn (array $item): bool => $item['service'] !== null)
                    )
                ) {
                    throw ValidationException::withMessages([
                        'payment_method' => __(self::ADVANCE_PAYMENT_MESSAGE),
                    ]);
                }

                $subtotal = array_sum(array_map(function (array $item) use ($lockedProducts): float {
                    if ($item['product'] !== null) {
                        return (float) $lockedProducts->get($item['product']->id)->price * $item['quantity'];
                    }

                    return (float) ($item['service']->price ?? 0) * $item['quantity'];
                }, $cart));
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
                    if ($item['product'] !== null) {
                        $lockedProduct = $lockedProducts->get($item['product']->id);
                        $orderItem = OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => $lockedProduct->id,
                            'soft_service_id' => null,
                            'product_name' => $lockedProduct->name,
                            'unit_price' => $lockedProduct->price,
                            'quantity' => $item['quantity'],
                            'subtotal' => (float) $lockedProduct->price * $item['quantity'],
                        ]);
                        $lockedProduct->decrement('stock', $item['quantity']);
                    } else {
                        $orderItem = OrderItem::create([
                            'order_id' => $order->id,
                            'product_id' => null,
                            'soft_service_id' => $item['service']->id,
                            'product_name' => $item['service']->translated('title'),
                            'unit_price' => $item['service']->price ?? 0,
                            'quantity' => 1,
                            'subtotal' => (float) ($item['service']->price ?? 0),
                        ]);

                        $requirementValues = $requirements[$item['service']->id]
                            ?? $request->session()->get('service_requirements.'.$item['service']->id, []);
                        foreach ($item['service']->requirements as $requirement) {
                            $value = $requirementValues[$requirement->id] ?? null;
                            if ($requirement->field_type === 'file') {
                                if (! $value instanceof UploadedFile) {
                                    continue;
                                }

                                $filePath = $value->store('order-requirements/'.$order->number, 'local');
                                if (! is_string($filePath)) {
                                    throw new RuntimeException('Unable to store a digital service requirement file.');
                                }

                                $storedRequirementPaths[] = $filePath;
                                $orderItem->requirements()->create([
                                    'label' => $requirement->label,
                                    'value' => $this->requirementFileName($value),
                                    'file_path' => $filePath,
                                ]);

                                continue;
                            }

                            if ($value !== null && $value !== '') {
                                $orderItem->requirements()->create([
                                    'label' => $requirement->label,
                                    'value' => $value,
                                ]);
                            }
                        }
                    }
                }
                if ($validCoupon) {
                    $validCoupon->increment('used_count');
                }

                return $order;
            });
            $transactionCommitted = true;
        } finally {
            if (! $transactionCommitted && $storedRequirementPaths !== []) {
                $this->deleteStoredRequirementFiles($storedRequirementPaths);
            }
        }

        $request->session()->forget('cart');
        $request->session()->forget('coupon_code');
        $request->session()->put('checkout_order_id', $order->id);

        return redirect()->route('checkout.success', $order)->with('status', 'Order placed successfully.');
    }

    public function success(Order $order): View
    {
        $ownsOrder = auth()->check() && (int) auth()->id() === (int) $order->user_id;
        abort_unless($ownsOrder || session('checkout_order_id') === $order->id, 404);

        $order->load('items.requirements')->loadCount('paymentProof');

        return view('checkout.success', ['order' => $order]);
    }

    public function downloadRequirement(Request $request, Order $order, OrderItemRequirement $requirement): StreamedResponse
    {
        $user = $request->user();
        $ownsOrder = $user !== null && (int) $user->id === (int) $order->user_id;
        $isSuperAdmin = $user?->role === UserRole::SuperAdmin;
        $ownsGuestCheckout = $user === null && (int) $request->session()->get('checkout_order_id') === (int) $order->id;

        abort_unless(
            ($ownsOrder || $isSuperAdmin || $ownsGuestCheckout)
            && $requirement->file_path !== null
            && (int) $requirement->orderItem?->order_id === (int) $order->id,
            404,
        );

        $disk = Storage::disk('local');
        abort_unless($disk->exists($requirement->file_path), 404);

        return $disk->download($requirement->file_path, $requirement->value, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function deleteStoredRequirementFiles(array $paths): void
    {
        if ($paths !== [] && ! Storage::disk('local')->delete($paths)) {
            throw new RuntimeException('Unable to remove uploaded requirement files after a failed order transaction.');
        }
    }

    private function requirementFileName(UploadedFile $file): string
    {
        $fileName = basename(str_replace('\\', '/', $file->getClientOriginalName()));
        $fileName = preg_replace('/[\x00-\x1F\x7F]/', '', $fileName) ?? '';
        $fileName = mb_substr(trim($fileName), 0, 255);

        return $fileName !== '' ? $fileName : 'uploaded-file';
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
        foreach (Product::whereIn('id', $productIds)->get() as $product) {
            $items[] = [
                'product' => $product,
                'service' => null,
                'quantity' => (int) $cart[$product->id],
                'subtotal' => (float) $product->price * (int) $cart[$product->id],
            ];
        }
        foreach (SoftService::with(['requirements', 'media'])->whereIn('id', $serviceIds)->get() as $service) {
            $items[] = [
                'product' => null,
                'service' => $service,
                'quantity' => 1,
                'subtotal' => (float) ($service->price ?? 0),
            ];
        }

        return $items;
    }

    private function cartRequiresAdvancePayment(array $cart): bool
    {
        foreach ($cart as $item) {
            if ($item['service'] !== null) {
                return true;
            }
            if ($item['product'] !== null && $item['product']->requires_advance_payment) {
                return true;
            }
        }

        return false;
    }

    private function cartRequiresPhysicalDelivery(array $cart): bool
    {
        foreach ($cart as $item) {
            if ($item['product'] !== null) {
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
