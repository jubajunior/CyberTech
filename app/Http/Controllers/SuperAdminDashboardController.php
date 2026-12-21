<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SuperAdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboards.super-admin', [
            'recentOrders' => [
                ['number' => 'CT-20841', 'customer' => __('আরিফ রহমান'), 'product' => 'MacBook Air M3', 'date' => __('আজ, ১০:২৪ AM'), 'status' => __('প্রসেসিং'), 'statusClass' => 'bg-amber-50 text-amber-700', 'amount' => __('৳১,৪৯,৯৯৯')],
                ['number' => 'CT-20840', 'customer' => __('নুসরাত জাহান'), 'product' => 'Sony WH-1000XM5', 'date' => __('আজ, ১০:০৮ AM'), 'status' => __('শিপড'), 'statusClass' => 'bg-sky-50 text-sky-700', 'amount' => __('৳৩৯,৯৯০')],
                ['number' => 'CT-20839', 'customer' => __('সামিউল ইসলাম'), 'product' => 'Keychron K2 Pro', 'date' => __('আজ, ০৯:৫২ AM'), 'status' => __('ডেলিভারড'), 'statusClass' => 'bg-emerald-50 text-emerald-700', 'amount' => __('৳১৪,২০০')],
                ['number' => 'CT-20838', 'customer' => __('তানভীর আহমেদ'), 'product' => 'Anker 737 Power Bank', 'date' => __('আজ, ০৯:৩১ AM'), 'status' => __('প্রসেসিং'), 'statusClass' => 'bg-amber-50 text-amber-700', 'amount' => __('৳১১,৯৯০')],
            ],
            'inventory' => [
                ['name' => 'MacBook Air M3 16/512', 'sku' => 'APL-MBA-16512', 'stock' => 4, 'tone' => 'bg-rose-500'],
                ['name' => 'Sony WH-1000XM5', 'sku' => 'SNY-WH1000XM5', 'stock' => 7, 'tone' => 'bg-amber-500'],
                ['name' => 'Logitech MX Keys Mini', 'sku' => 'LOG-MXK-MINI', 'stock' => 9, 'tone' => 'bg-amber-500'],
            ],
        ]);
    }
}
