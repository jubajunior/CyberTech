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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->json('name');
            $table->json('description');
            $table->string('payment_number', 50)->nullable();
            $table->string('qr_image_path')->nullable();
            $table->boolean('requires_proof')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });

        $timestamp = now();
        DB::table('payment_methods')->insert([
            [
                'code' => 'cod',
                'name' => json_encode(['en' => 'Cash on delivery', 'bn' => 'ক্যাশ অন ডেলিভারি', 'ar' => 'الدفع عند الاستلام'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode(['en' => 'Pay when your order arrives.', 'bn' => 'অর্ডার পৌঁছলে পেমেন্ট করুন।', 'ar' => 'ادفع عند وصول الطلب.'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'payment_number' => null,
                'qr_image_path' => null,
                'requires_proof' => false,
                'is_active' => true,
                'sort_order' => 10,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'code' => 'bangla_qr',
                'name' => json_encode(['en' => 'Bangla QR / Bank', 'bn' => 'বাংলা QR / ব্যাংক', 'ar' => 'Bangla QR / Bank'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode(['en' => 'Pay by scanning a Bangla QR code.', 'bn' => 'বাংলা QR কোড স্ক্যান করে পেমেন্ট করুন।', 'ar' => 'ادفع بمسح رمز Bangla QR.'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'payment_number' => null,
                'qr_image_path' => 'img/bangla-qr.png',
                'requires_proof' => true,
                'is_active' => true,
                'sort_order' => 20,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'code' => 'bkash',
                'name' => json_encode(['en' => 'bKash', 'bn' => 'বিকাশ', 'ar' => 'bKash'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode(['en' => 'Send payment to this bKash number, then upload the completed payment screenshot.', 'bn' => 'এই বিকাশ নম্বরে পেমেন্ট করে সম্পন্ন পেমেন্টের স্ক্রিনশট আপলোড করুন।', 'ar' => 'أرسل الدفعة إلى رقم bKash هذا، ثم ارفع لقطة شاشة الدفع المكتمل.'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'payment_number' => '01575130424',
                'qr_image_path' => null,
                'requires_proof' => true,
                'is_active' => true,
                'sort_order' => 30,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'code' => 'nagad',
                'name' => json_encode(['en' => 'Nagad', 'bn' => 'নগদ', 'ar' => 'Nagad'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode(['en' => 'Send payment to this Nagad number, then upload the completed payment screenshot.', 'bn' => 'এই নগদ নম্বরে পেমেন্ট করে সম্পন্ন পেমেন্টের স্ক্রিনশট আপলোড করুন।', 'ar' => 'أرسل الدفعة إلى رقم Nagad هذا، ثم ارفع لقطة شاشة الدفع المكتمل.'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'payment_number' => '01575130424',
                'qr_image_path' => null,
                'requires_proof' => true,
                'is_active' => true,
                'sort_order' => 40,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'code' => 'bank',
                'name' => json_encode(['en' => 'Bank', 'bn' => 'ব্যাংক', 'ar' => 'بنك'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'description' => json_encode(['en' => 'Pay through a bank transfer.', 'bn' => 'ব্যাংক ট্রান্সফারের মাধ্যমে পেমেন্ট করুন।', 'ar' => 'ادفع عبر التحويل البنكي.'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'payment_number' => null,
                'qr_image_path' => null,
                'requires_proof' => false,
                'is_active' => false,
                'sort_order' => 50,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
