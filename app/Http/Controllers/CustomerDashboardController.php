<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboards.customer', [
            'orders' => [
                [
                    'number' => 'CT-20841',
                    'product' => 'MacBook Air M3',
                    'details' => __('13-inch · 16GB · 512GB'),
                    'date' => __('আজ, সকাল ১০:২৪'),
                    'status' => __('পথে আছে'),
                    'statusClass' => 'bg-sky-50 text-sky-700',
                    'amount' => __('৳১,৪৯,৯৯৯'),
                ],
                [
                    'number' => 'CT-20792',
                    'product' => 'Logitech MX Master 3S',
                    'details' => __('Wireless mouse · Graphite'),
                    'date' => __('১২ জুন, ২০২৬'),
                    'status' => __('ডেলিভারড'),
                    'statusClass' => 'bg-emerald-50 text-emerald-700',
                    'amount' => __('৳১২,৫০০'),
                ],
            ],
            'recommendations' => [
                [
                    'name' => 'Sony WH-1000XM5',
                    'category' => __('অডিও'),
                    'price' => __('৳৩৯,৯৯০'),
                    'badge' => __('বেস্টসেলার'),
                    'icon' => '🎧',
                    'tone' => 'from-violet-100 to-indigo-50',
                ],
                [
                    'name' => 'Keychron K2 Pro',
                    'category' => __('কিবোর্ড'),
                    'price' => __('৳১৪,২০০'),
                    'badge' => __('নতুন'),
                    'icon' => '⌨️',
                    'tone' => 'from-amber-100 to-orange-50',
                ],
                [
                    'name' => 'Anker 737 Power Bank',
                    'category' => __('অ্যাক্সেসরিজ'),
                    'price' => __('৳১১,৯৯০'),
                    'badge' => __('১০% ছাড়'),
                    'icon' => '🔋',
                    'tone' => 'from-cyan-100 to-sky-50',
                ],
                [
                    'name' => 'Logitech Brio 4K',
                    'category' => __('ক্যামেরা'),
                    'price' => __('৳২২,৫০০'),
                    'badge' => __('জনপ্রিয়'),
                    'icon' => '📷',
                    'tone' => 'from-rose-100 to-pink-50',
                ],
            ],
        ]);
    }
}
