<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('soft_services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->text('description');
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $services = [
            ['পেপস্টোর ডিজাইন', 'আপনার অনলাইন স্টোরের জন্য কাস্টম ডিজাইন — ডেমো সার্ভিস।', 2500],
            ['ফেসবুক পেজ ভেরিফিকেশন', 'পেজ ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।', 5000],
            ['ফেসবুক আইডি ভেরিফিকেশন', 'প্রোফাইল ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।', 4000],
            ['অ্যাডভার্টাইজিং', 'ডিজিটাল বিজ্ঞাপন ক্যাম্পেইন পরিকল্পনা — ডেমো সার্ভিস।', 1500],
        ];

        foreach ($services as $sortOrder => [$title, $description, $price]) {
            DB::table('soft_services')->insert([
                'title' => $title,
                'description' => $description,
                'price' => $price,
                'sort_order' => $sortOrder,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soft_services');
    }
};
