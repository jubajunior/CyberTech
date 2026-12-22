<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperAdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $recentOrders = Order::with('items')->latest()->limit(4)->get()->map(function (Order $order) {
            $statusClasses = [
                'pending' => 'bg-amber-50 text-amber-700',
                'processing' => 'bg-sky-50 text-sky-700',
                'shipped' => 'bg-indigo-50 text-indigo-700',
                'delivered' => 'bg-emerald-50 text-emerald-700',
                'cancelled' => 'bg-rose-50 text-rose-700',
            ];

            return [
                'id' => $order->id,
                'number' => $order->number,
                'customer' => $order->customer_name,
                'product' => $order->items->first()?->product_name ?? 'Order',
                'date' => $order->created_at->format('M d, Y'),
                'status' => ucfirst($order->status),
                'statusClass' => $statusClasses[$order->status] ?? 'bg-slate-100 text-slate-700',
                'amount' => '৳'.number_format((float) $order->total, 2),
            ];
        })->all();

        $lowStock = Product::where('is_active', true)->where('stock', '<', 10)->orderBy('stock')->limit(5)->get();
        $period = $request->string('period')->toString() === 'month' ? 'month' : 'week';
        $dayCount = $period === 'month' ? 30 : 7;
        $periodStart = now()->subDays($dayCount - 1)->startOfDay();
        $dailyOrders = Order::where('created_at', '>=', $periodStart)
            ->where('status', '!=', 'cancelled')
            ->get(['created_at', 'total']);

        $chartData = collect(range(0, $dayCount - 1))->map(function (int $offset) use ($periodStart, $dailyOrders, $dayCount) {
            $day = $periodStart->copy()->addDays($offset);

            return [
                'label' => $day->format('M d'),
                'x' => round($dayCount === 1 ? 40 : 40 + ($offset * 640 / ($dayCount - 1)), 2),
                'amount' => (float) $dailyOrders
                    ->filter(fn (Order $order) => $order->created_at->isSameDay($day))
                    ->sum('total'),
            ];
        });
        $chartMax = (float) max(1, $chartData->max('amount'));
        $chartPoints = $chartData->values()->map(function (array $data, int $index) use ($chartMax, $dayCount) {
            $x = $dayCount === 1 ? 40 : 40 + ($index * 640 / ($dayCount - 1));
            $y = 210 - (((float) $data['amount'] / $chartMax) * 170);

            return round($x, 2).','.round($y, 2);
        })->implode(' ');
        $chartPolygon = $chartPoints.' 680,210 40,210';
        $chartLabels = $chartData->filter(function (array $data, int $index) use ($dayCount) {
            $step = $dayCount === 7 ? 1 : 5;

            return $index % $step === 0 || $index === $dayCount - 1;
        })->values();

        $totalOrderCount = Order::count();
        $fulfilledOrders = Order::where('status', 'delivered')->count();
        $nonCancelledOrders = Order::where('status', '!=', 'cancelled')->count();
        $orderFulfillment = $nonCancelledOrders > 0
            ? round(($fulfilledOrders / $nonCancelledOrders) * 100)
            : 0;
        $paymentCompletion = $totalOrderCount > 0
            ? round((Order::where('payment_status', 'paid')->count() / $totalOrderCount) * 100)
            : 0;
        $approvedReviewAverage = (float) ProductReview::where('is_approved', true)->avg('rating');
        $customerSatisfaction = round(($approvedReviewAverage / 5) * 100);

        return view('dashboards.super-admin', [
            'recentOrders' => $recentOrders,
            'inventory' => $lowStock
                ->map(fn (Product $product) => [
                    'name' => $product->name,
                    'sku' => $product->sku ?: '—',
                    'stock' => $product->stock,
                    'tone' => $product->stock < 5 ? 'bg-rose-500' : 'bg-amber-500',
                ])
                ->all(),
            'lowStockCount' => Product::where('is_active', true)->where('stock', '<', 10)->count(),
            'totalSales' => (float) Order::where('status', '!=', 'cancelled')->sum('total'),
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'customerCount' => User::where('role', 'customer')->count(),
            'period' => $period,
            'chartPoints' => $chartPoints,
            'chartPolygon' => $chartPolygon,
            'chartLabels' => $chartLabels,
            'chartWeekTotal' => (float) $chartData->sum('amount'),
            'orderFulfillment' => $orderFulfillment,
            'paymentCompletion' => $paymentCompletion,
            'customerSatisfaction' => $customerSatisfaction,
        ]);
    }
}
