<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderManagementController extends Controller
{
    public function adminIndex(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::with(['items', 'user'])->latest()->paginate(20),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('status', 'Order status updated.');
    }

    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed,refunded'],
        ]);

        $order->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paid' ? now() : null,
        ]);

        return back()->with('status', 'Payment status updated.');
    }

    public function updateShipment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'courier' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:150'],
            'shipment_status' => ['required', 'in:not_shipped,picked_up,in_transit,out_for_delivery,delivered,returned'],
        ]);

        $order->update([
            ...$validated,
            'shipped_at' => in_array($validated['shipment_status'], ['picked_up', 'in_transit', 'out_for_delivery', 'delivered'], true)
                ? ($order->shipped_at ?? now())
                : null,
        ]);

        return back()->with('status', 'Shipment details updated.');
    }

    public function customerIndex(): View
    {
        return view('orders.index', [
            'orders' => Order::with('items')
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10),
        ]);
    }

    public function track(Order $order): View
    {
        abort_unless(auth()->id() === $order->user_id, 403);

        return view('orders.track', ['order' => $order->load('items')]);
    }
}
