<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function __invoke(): View
    {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (Order $order) {
                $statusClasses = [
                    'pending' => 'bg-amber-50 text-amber-700',
                    'processing' => 'bg-sky-50 text-sky-700',
                    'shipped' => 'bg-indigo-50 text-indigo-700',
                    'delivered' => 'bg-emerald-50 text-emerald-700',
                    'cancelled' => 'bg-rose-50 text-rose-700',
                ];

                return [
                    'number' => $order->number,
                    'product' => $order->items->first()?->product_name ?? 'Order',
                    'details' => $order->items->count().' '.($order->items->count() === 1 ? 'item' : 'items'),
                    'date' => $order->created_at->format('M d, Y'),
                    'status' => ucfirst($order->status),
                    'statusClass' => $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-700',
                    'amount' => '৳'.number_format((float) $order->total, 2),
                    'id' => $order->id,
                ];
            })
            ->all();

        $allOrders = Order::where('user_id', auth()->id());
        $wishlistCount = WishlistItem::where('user_id', auth()->id())->count();
        $inProgressCount = (clone $allOrders)
            ->whereIn('status', ['pending', 'processing', 'shipped'])
            ->count();

        $recommendations = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->limit(4)
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'category' => $product->category?->name ?? 'Products',
                'price' => '৳'.number_format((float) $product->price, 2),
                'badge' => $product->is_featured ? 'Featured' : 'Popular',
                'image' => $product->image_url,
            ])
            ->all();

        return view('dashboards.customer', [
            'orders' => $orders,
            'recommendations' => $recommendations,
            'totalOrderCount' => (clone $allOrders)->count(),
            'inProgressCount' => $inProgressCount,
            'wishlistCount' => $wishlistCount,
        ]);
    }
}
