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
        Schema::table('soft_services', function (Blueprint $table) {
            $table->json('translations')->nullable();
        });

        $knownTranslations = [
            'title' => [
                'পেপস্টোর ডিজাইন' => [
                    'en' => 'Online Store Design',
                    'bn' => 'পেপস্টোর ডিজাইন',
                    'ar' => 'تصميم متجر إلكتروني',
                ],
                'ফেসবুক পেজ ভেরিফিকেশন' => [
                    'en' => 'Facebook Page Verification',
                    'bn' => 'ফেসবুক পেজ ভেরিফিকেশন',
                    'ar' => 'توثيق صفحة فيسبوك',
                ],
                'ফেসবুক আইডি ভেরিফিকেশন' => [
                    'en' => 'Facebook Profile Verification',
                    'bn' => 'ফেসবুক আইডি ভেরিফিকেশন',
                    'ar' => 'توثيق ملف فيسبوك الشخصي',
                ],
                'অ্যাডভার্টাইজিং' => [
                    'en' => 'Advertising',
                    'bn' => 'অ্যাডভার্টাইজিং',
                    'ar' => 'الإعلان',
                ],
            ],
            'description' => [
                'আপনার অনলাইন স্টোরের জন্য কাস্টম ডিজাইন — ডেমো সার্ভিস।' => [
                    'en' => 'Custom design for your online store — demo service.',
                    'bn' => 'আপনার অনলাইন স্টোরের জন্য কাস্টম ডিজাইন — ডেমো সার্ভিস।',
                    'ar' => 'تصميم مخصص لمتجرك الإلكتروني — خدمة تجريبية.',
                ],
                'পেজ ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।' => [
                    'en' => 'Guidance on the page verification process — demo service.',
                    'bn' => 'পেজ ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।',
                    'ar' => 'إرشادات حول عملية توثيق الصفحة — خدمة تجريبية.',
                ],
                'প্রোফাইল ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।' => [
                    'en' => 'Guidance on the profile verification process — demo service.',
                    'bn' => 'প্রোফাইল ভেরিফিকেশন প্রক্রিয়া সম্পর্কে নির্দেশনা — ডেমো সার্ভিস।',
                    'ar' => 'إرشادات حول عملية توثيق الملف الشخصي — خدمة تجريبية.',
                ],
                'ডিজিটাল বিজ্ঞাপন ক্যাম্পেইন পরিকল্পনা — ডেমো সার্ভিস।' => [
                    'en' => 'Digital advertising campaign planning — demo service.',
                    'bn' => 'ডিজিটাল বিজ্ঞাপন ক্যাম্পেইন পরিকল্পনা — ডেমো সার্ভিস।',
                    'ar' => 'تخطيط حملات الإعلانات الرقمية — خدمة تجريبية.',
                ],
            ],
        ];

        foreach (DB::table('soft_services')->orderBy('id')->get(['id', 'title', 'description']) as $service) {
            $translations = [
                'title' => ['bn' => $service->title],
                'description' => ['bn' => $service->description],
            ];

            foreach (['title', 'description'] as $field) {
                if (isset($knownTranslations[$field][$service->{$field}])) {
                    $translations[$field] = $knownTranslations[$field][$service->{$field}];
                }
            }

            DB::table('soft_services')->where('id', $service->id)->update([
                'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('soft_services', function (Blueprint $table) {
            $table->dropColumn('translations');
        });
    }
};
