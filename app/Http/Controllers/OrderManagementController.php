<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderManagementController extends Controller
{
    private const ORDER_STATUSES = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    private const PAYMENT_STATUSES = ['pending', 'paid', 'failed', 'refunded'];

    private const SHIPMENT_STATUSES = ['not_shipped', 'picked_up', 'in_transit', 'out_for_delivery', 'delivered', 'returned'];

    private const MAX_AMOUNT_CENTS = 999999999999;

    private const PAYMENT_PROOF_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function adminIndex(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $orders = $this->adminOrdersQuery($filters)
            ->with(['items.requirements', 'allItems.requirements', 'paymentMethod'])
            ->withCount('paymentProof')
            ->latest()
            ->paginate(20)
            ->appends($filters);

        return view('admin.orders.index', [
            'orders' => $orders,
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'price', 'stock', 'is_active']),
            'filters' => $filters,
            'orderStatuses' => self::ORDER_STATUSES,
            'paymentStatuses' => self::PAYMENT_STATUSES,
            'paymentMethods' => PaymentMethod::query()->orderBy('sort_order')->orderBy('id')->get(),
            'shipmentStatuses' => self::SHIPMENT_STATUSES,
        ]);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($validated): void {
            $order = Order::create([
                ...$this->orderAttributes($validated),
                'number' => ($validated['number'] ?? null) ?: $this->generateOrderNumber(),
                'user_id' => null,
                'coupon_code' => null,
                'subtotal' => '0.00',
                'total' => '0.00',
                'paid_at' => $validated['payment_status'] === 'paid' ? now() : null,
                'shipped_at' => $validated['shipment_status'] === 'not_shipped' ? null : now(),
            ]);

            $this->synchronizeOrderItems($order, $validated['items']);
        });

        return redirect()->route('admin.orders.index')->with('status', 'Order created.');
    }

    public function updateAdmin(Request $request, Order $order): RedirectResponse|JsonResponse
    {
        $validated = $this->validateOrder($request, $order);

        $updatedOrder = DB::transaction(function () use ($validated, $order): Order {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $lockedOrder->update([
                ...$this->orderAttributes($validated),
                'number' => $validated['number'],
                'paid_at' => $validated['payment_status'] === 'paid'
                    ? ($lockedOrder->paid_at ?? now())
                    : $lockedOrder->paid_at,
                'shipped_at' => $validated['shipment_status'] === 'not_shipped'
                    ? $lockedOrder->shipped_at
                    : ($lockedOrder->shipped_at ?? now()),
            ]);

            $this->synchronizeOrderItems($lockedOrder, $validated['items']);

            return $lockedOrder->refresh();
        });

        if ($request->expectsJson()) {
            $itemCount = $updatedOrder->items()->count();
            $retainedItemCount = $updatedOrder->allItems()->whereNotNull('removed_at')->count();

            return response()->json([
                'message' => 'Order updated.',
                'order' => [
                    'id' => $updatedOrder->id,
                    'number' => $updatedOrder->number,
                    'customer_name' => $updatedOrder->customer_name,
                    'customer_email' => $updatedOrder->customer_email,
                    'customer_phone' => $updatedOrder->customer_phone,
                    'item_count' => $itemCount,
                    'retained_item_count' => $retainedItemCount,
                    'subtotal' => $updatedOrder->subtotal,
                    'total' => $updatedOrder->total,
                    'status_label' => __(ucfirst($updatedOrder->status)),
                    'payment_status_label' => __(ucfirst($updatedOrder->payment_status)),
                    'payment_method_label' => $updatedOrder->paymentMethodLabel(),
                    'shipment_status_label' => __(ucwords(str_replace('_', ' ', $updatedOrder->shipment_status))),
                    'courier' => $updatedOrder->courier,
                    'courier_label' => $updatedOrder->courier ?: __('No courier'),
                    'tracking_number' => $updatedOrder->tracking_number,
                ],
            ]);
        }

        return redirect()->route('admin.orders.index')->with('status', 'Order updated.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::ORDER_STATUSES)],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('status', 'Order status updated.');
    }

    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(self::PAYMENT_STATUSES)],
        ]);

        $order->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paid' ? ($order->paid_at ?? now()) : $order->paid_at,
        ]);

        return back()->with('status', 'Payment status updated.');
    }

    public function updateShipment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'courier' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:150'],
            'shipment_status' => ['required', Rule::in(self::SHIPMENT_STATUSES)],
        ]);

        $order->update([
            ...$validated,
            'shipped_at' => $validated['shipment_status'] === 'not_shipped'
                ? $order->shipped_at
                : ($order->shipped_at ?? now()),
        ]);

        return back()->with('status', 'Shipment details updated.');
    }

    public function archive(Order $order): RedirectResponse
    {
        $order->update(['archived_at' => now()]);

        return back()->with('status', 'Order archived. Its order and item records have been preserved.');
    }

    public function restore(Order $order): RedirectResponse
    {
        $order->update(['archived_at' => null]);

        return back()->with('status', 'Order restored.');
    }

    public function exportAdmin(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        return response()->streamDownload(function () use ($filters): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            fputcsv($output, [
                'Order number',
                'User ID',
                'Created at',
                'Archived at',
                'Customer name',
                'Customer email',
                'Customer phone',
                'Shipping address',
                'Division',
                'District',
                'Area',
                'House / street',
                'Payment method',
                'Payment status',
                'Paid at',
                'Order status',
                'Shipment status',
                'Courier',
                'Tracking number',
                'Shipped at',
                'Coupon code',
                'Subtotal',
                'Shipping',
                'Discount',
                'Total',
                'Item ID',
                'Product ID',
                'Digital service ID',
                'Item name snapshot',
                'Unit price',
                'Quantity',
                'Item subtotal',
                'Requirements',
                'Item removed at',
            ], ',', '"', '');

            $this->adminOrdersQuery($filters)
                ->with('allItems.requirements')
                ->orderBy('id')
                ->chunkById(500, function (EloquentCollection $orders) use ($output): void {
                    foreach ($orders as $order) {
                        $items = $order->allItems->isEmpty() ? [null] : $order->allItems;

                        foreach ($items as $item) {
                            $row = [
                                $order->number,
                                $order->user_id,
                                $order->created_at?->toIso8601String(),
                                $order->archived_at?->toIso8601String(),
                                $order->customer_name,
                                $order->customer_email,
                                $order->customer_phone,
                                $order->shipping_address,
                                $order->division,
                                $order->district,
                                $order->area_name,
                                $order->house_street,
                                $order->payment_method,
                                $order->payment_status,
                                $order->paid_at?->toIso8601String(),
                                $order->status,
                                $order->shipment_status,
                                $order->courier,
                                $order->tracking_number,
                                $order->shipped_at?->toIso8601String(),
                                $order->coupon_code,
                                $order->subtotal,
                                $order->shipping,
                                $order->discount,
                                $order->total,
                                $item?->id,
                                $item?->product_id,
                                $item?->soft_service_id,
                                $item?->product_name,
                                $item?->unit_price,
                                $item?->quantity,
                                $item?->subtotal,
                                $item ? json_encode($item->requirements->mapWithKeys(fn ($requirement) => [$requirement->label => $requirement->value])->all(), JSON_UNESCAPED_UNICODE) : null,
                                $item?->removed_at?->toIso8601String(),
                            ];

                            fputcsv($output, array_map($this->spreadsheetSafeValue(...), $row), ',', '"', '');
                        }
                    }
                });

            fclose($output);
        }, 'orders-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadPaymentProof(Order $order): StreamedResponse
    {
        $proof = $this->paymentProofContent($order);
        $extension = self::PAYMENT_PROOF_EXTENSIONS[$proof['mime_type']];

        return response()->streamDownload(
            static function () use ($proof): void {
                echo $proof['file_data'];
            },
            'payment-proof-'.$order->number.'.'.$extension,
            ['Content-Type' => $proof['mime_type']],
        );
    }

    public function previewPaymentProof(Order $order): Response
    {
        $proof = $this->paymentProofContent($order);
        $extension = self::PAYMENT_PROOF_EXTENSIONS[$proof['mime_type']];

        return response($proof['file_data'], 200, [
            'Content-Type' => $proof['mime_type'],
            'Content-Disposition' => 'inline; filename="payment-proof-preview.'.$extension.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * @return array{file_data: string, mime_type: string}
     */
    private function paymentProofContent(Order $order): array
    {
        $paymentProof = $order->paymentProof;
        if ($paymentProof !== null) {
            $fileData = $paymentProof->file_data;
            $mimeType = $paymentProof->mime_type;
        } else {
            $path = $order->payment_proof_path;
            $disk = Storage::disk('local');
            abort_unless(is_string($path) && $disk->exists($path), 404);

            $fileData = $disk->get($path);
            $mimeType = $disk->mimeType($path);
        }

        abort_unless(
            is_string($fileData)
                && is_string($mimeType)
                && array_key_exists($mimeType, self::PAYMENT_PROOF_EXTENSIONS),
            404,
        );

        return [
            'file_data' => $fileData,
            'mime_type' => $mimeType,
        ];
    }

    public function customerIndex(): View
    {
        return view('orders.index', [
            'orders' => Order::with(['items.requirements', 'paymentMethod'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10),
        ]);
    }

    public function track(Order $order): View
    {
        abort_unless(auth()->id() === $order->user_id, 403);

        return view('orders.track', ['order' => $order->load(['items.requirements', 'paymentMethod'])]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request, ?Order $order = null): array
    {
        $numberRule = Rule::unique('orders', 'number');

        if ($order !== null) {
            $numberRule->ignore($order->id);
        }

        $paymentMethodRule = Rule::exists('payment_methods', 'code');
        if ($order === null || $request->input('payment_method') !== $order->payment_method) {
            $paymentMethodRule->where('is_active', true);
        }

        $validated = $request->validate([
            'number' => [$order === null ? 'nullable' : 'required', 'string', 'max:255', $numberRule],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'division' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'area_name' => ['nullable', 'string', 'max:100'],
            'house_street' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', $paymentMethodRule],
            'payment_status' => ['required', Rule::in(self::PAYMENT_STATUSES)],
            'status' => ['required', Rule::in(self::ORDER_STATUSES)],
            'shipping' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'discount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'courier' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:150'],
            'shipment_status' => ['required', Rule::in(self::SHIPMENT_STATUSES)],
            'items' => ['required', 'array', 'min:1', 'max:500'],
            'items.*' => ['required', 'array'],
            'items.*.id' => ['nullable', 'integer', 'distinct'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
            'items.*.product_name' => ['required', 'string', 'max:255'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        if ($order !== null) {
            $allowedItemIds = $order->items()->pluck('id')->all();

            foreach ($validated['items'] as $item) {
                if (isset($item['id']) && ! in_array((int) $item['id'], $allowedItemIds, true)) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected order items are invalid.',
                    ]);
                }
            }
        }

        return $validated;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function orderAttributes(array $validated): array
    {
        return [
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'division' => $validated['division'] ?? null,
            'district' => $validated['district'] ?? null,
            'area_name' => $validated['area_name'] ?? null,
            'house_street' => $validated['house_street'] ?? null,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_status'],
            'status' => $validated['status'],
            'shipping' => $validated['shipping'],
            'discount' => $validated['discount'],
            'courier' => $validated['courier'] ?? null,
            'tracking_number' => $validated['tracking_number'] ?? null,
            'shipment_status' => $validated['shipment_status'],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function synchronizeOrderItems(Order $order, array $items): void
    {
        $existingItems = $order->items()->lockForUpdate()->get()->keyBy('id');
        $retainedItemIds = [];
        $oldQuantities = [];
        $newQuantities = [];
        $subtotalCents = 0;
        $preparedItems = [];

        foreach ($existingItems as $existingItem) {
            if ($existingItem->product_id !== null) {
                $productId = (int) $existingItem->product_id;
                $oldQuantities[$productId] = ($oldQuantities[$productId] ?? 0) + $existingItem->quantity;
            }
        }

        foreach ($items as $index => $item) {
            $quantity = (int) $item['quantity'];
            $unitPriceCents = (int) round((float) $item['unit_price'] * 100);
            $itemSubtotalCents = $unitPriceCents * $quantity;

            if ($itemSubtotalCents > self::MAX_AMOUNT_CENTS) {
                throw ValidationException::withMessages([
                    "items.{$index}.unit_price" => 'The item subtotal is too large.',
                ]);
            }

            $subtotalCents += $itemSubtotalCents;
            $productId = isset($item['product_id']) ? (int) $item['product_id'] : null;

            if ($productId !== null) {
                $newQuantities[$productId] = ($newQuantities[$productId] ?? 0) + $quantity;
            }

            $preparedItems[] = [
                'id' => isset($item['id']) ? (int) $item['id'] : null,
                'product_id' => $productId,
                'product_name' => $item['product_name'],
                'unit_price' => $this->centsToDecimal($unitPriceCents),
                'quantity' => $quantity,
                'subtotal' => $this->centsToDecimal($itemSubtotalCents),
                'subtotal_cents' => $itemSubtotalCents,
            ];
        }

        if ($subtotalCents > self::MAX_AMOUNT_CENTS) {
            throw ValidationException::withMessages([
                'items' => 'The order subtotal is too large.',
            ]);
        }

        $discountCents = $this->amountToCents($order->discount);
        $shippingCents = $this->amountToCents($order->shipping);

        if ($discountCents > $subtotalCents) {
            throw ValidationException::withMessages([
                'discount' => 'The discount cannot be greater than the item subtotal.',
            ]);
        }

        $totalCents = $subtotalCents - $discountCents + $shippingCents;

        if ($totalCents > self::MAX_AMOUNT_CENTS) {
            throw ValidationException::withMessages([
                'shipping' => 'The resulting order total is too large.',
            ]);
        }

        $inventoryDeltas = [];

        foreach (array_unique([...array_keys($oldQuantities), ...array_keys($newQuantities)]) as $productId) {
            $inventoryDeltas[$productId] = ($newQuantities[$productId] ?? 0) - ($oldQuantities[$productId] ?? 0);
        }

        $products = Product::query()
            ->whereKey(array_keys($inventoryDeltas))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($inventoryDeltas as $productId => $delta) {
            if (! $products->has($productId)) {
                throw ValidationException::withMessages([
                    'items' => 'A linked product is no longer available.',
                ]);
            }

            if ($delta > 0 && $products->get($productId)->stock < $delta) {
                throw ValidationException::withMessages([
                    'items' => 'There is not enough stock to make this order change.',
                ]);
            }
        }

        foreach ($inventoryDeltas as $productId => $delta) {
            if ($delta > 0) {
                $products->get($productId)->decrement('stock', $delta);
            } elseif ($delta < 0) {
                $products->get($productId)->increment('stock', abs($delta));
            }
        }

        foreach ($preparedItems as $item) {
            $itemId = $item['id'];
            unset($item['id'], $item['subtotal_cents']);

            if ($itemId !== null) {
                $existingItem = $existingItems->get($itemId);

                if ($existingItem === null) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected order items are no longer available.',
                    ]);
                }

                $existingItem->update($item);
                $retainedItemIds[] = $itemId;
            } else {
                $order->items()->create($item);
            }
        }

        foreach ($existingItems as $existingItem) {
            if (! in_array($existingItem->id, $retainedItemIds, true)) {
                $existingItem->update(['removed_at' => now()]);
            }
        }

        $order->update([
            'subtotal' => $this->centsToDecimal($subtotalCents),
            'total' => $this->centsToDecimal($totalCents),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Order>
     */
    private function adminOrdersQuery(array $filters): Builder
    {
        return Order::query()
            ->when($filters['archive'] === 'active', fn (Builder $query) => $query->whereNull('archived_at'))
            ->when($filters['archive'] === 'archived', fn (Builder $query) => $query->whereNotNull('archived_at'))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['payment_status'] ?? null, fn (Builder $query, string $status) => $query->where('payment_status', $status))
            ->when(($filters['search'] ?? '') !== '', function (Builder $query) use ($filters): void {
                $search = $filters['search'];
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhere('tracking_number', 'like', "%{$search}%");
                });
            });
    }

    /**
     * @return array{search: ?string, status: ?string, payment_status: ?string, archive: string}
     */
    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(self::ORDER_STATUSES)],
            'payment_status' => ['nullable', Rule::in(self::PAYMENT_STATUSES)],
            'archive' => ['nullable', Rule::in(['active', 'archived', 'all'])],
        ]);

        return [
            'search' => $filters['search'] ?? null,
            'status' => $filters['status'] ?? null,
            'payment_status' => $filters['payment_status'] ?? null,
            'archive' => $filters['archive'] ?? 'active',
        ];
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'CT-'.Str::upper(Str::random(10));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }

    private function amountToCents(string|int|float $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function centsToDecimal(int $amount): string
    {
        return intdiv($amount, 100).'.'.str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }

    private function spreadsheetSafeValue(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
