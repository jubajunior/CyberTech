<?php

namespace Database\Seeders;

use App\Models\SoftService;
use Illuminate\Database\Seeder;

class SoftServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['পেপস্টোর ডিজাইন', 'আপনার অনলাইন স্টোরের জন্য কাস্টম ডিজাইন — ডেমো সার্ভিস।', 2500],
            ['ফেসবুক পেজ ভেরিফিকেশন', 'পেজ ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।', 5000],
            ['ফেসবুক আইডি ভেরিফিকেশন', 'প্রোফাইল ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।', 4000],
            ['অ্যাডভার্টাইজিং', 'ডিজিটাল বিজ্ঞাপন ক্যাম্পেইন পরিকল্পনা — ডেমো সার্ভিস।', 1500],
        ];

        foreach ($services as $sortOrder => [$title, $description, $price]) {
            SoftService::firstOrCreate(
                ['title' => $title],
                [
                    'description' => $description,
                    'price' => $price,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ],
            );
        }
    }
}
