<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $start = $request->date('start')
            ? Carbon::parse($request->date('start'))->startOfDay()
            : now()->subDays(29)->startOfDay();
        $end = $request->date('end')
            ? Carbon::parse($request->date('end'))->endOfDay()
            : now()->endOfDay();

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $orders = Order::whereBetween('created_at', [$start, $end]);
        $revenue = (float) (clone $orders)->where('status', '!=', 'cancelled')->sum('total');
        $orderCount = (clone $orders)->count();
        $cancelledCount = (clone $orders)->where('status', 'cancelled')->count();
        $paidCount = (clone $orders)->where('payment_status', 'paid')->count();
        $customerCount = User::where('role', 'customer')->count();

        $statusCounts = (clone $orders)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->all();

        $paymentCounts = (clone $orders)
            ->selectRaw('payment_status, COUNT(*) as aggregate')
            ->groupBy('payment_status')
            ->pluck('aggregate', 'payment_status')
            ->all();

        $topProducts = OrderItem::query()
            ->whereHas('order', fn ($query) => $query->whereBetween('created_at', [$start, $end]))
            ->selectRaw('product_name, SUM(quantity) as units, SUM(subtotal) as sales')
            ->groupBy('product_name')
            ->orderByDesc('units')
            ->limit(8)
            ->get();

        $lowStock = Product::where('is_active', true)->where('stock', '<', 10)->orderBy('stock')->limit(10)->get();

        $dailyRevenue = (clone $orders)
            ->where('status', '!=', 'cancelled')
            ->selectRaw('DATE(created_at) as period, SUM(total) as revenue')
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('revenue', 'period')
            ->all();

        return view('admin.reports.index', [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'revenue' => $revenue,
            'orderCount' => $orderCount,
            'cancelledCount' => $cancelledCount,
            'paidCount' => $paidCount,
            'customerCount' => $customerCount,
            'statusCounts' => $statusCounts,
            'paymentCounts' => $paymentCounts,
            'topProducts' => $topProducts,
            'lowStock' => $lowStock,
            'dailyRevenue' => $dailyRevenue,
        ]);
    }
}
