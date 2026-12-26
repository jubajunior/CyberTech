<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Restore missing built-in methods without overwriting admin changes.
     */
    public function run(): void
    {
        foreach ([
            [
                'code' => 'cod',
                'name' => ['en' => 'Cash on delivery', 'bn' => 'ক্যাশ অন ডেলিভারি', 'ar' => 'الدفع عند الاستلام'],
                'description' => ['en' => 'Pay when your order arrives.', 'bn' => 'অর্ডার পৌঁছলে পেমেন্ট করুন।', 'ar' => 'ادفع عند وصول الطلب.'],
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'code' => 'bangla_qr',
                'name' => ['en' => 'Bangla QR / Bank', 'bn' => 'বাংলা QR / ব্যাংক', 'ar' => 'Bangla QR / Bank'],
                'description' => ['en' => 'Pay by scanning a Bangla QR code.', 'bn' => 'বাংলা QR কোড স্ক্যান করে পেমেন্ট করুন।', 'ar' => 'ادفع بمسح رمز Bangla QR.'],
                'qr_image_path' => 'img/bangla-qr.png',
                'requires_proof' => true,
                'is_active' => true,
                'sort_order' => 20,
            ],
            [
                'code' => 'bkash',
                'name' => ['en' => 'bKash', 'bn' => 'বিকাশ', 'ar' => 'bKash'],
                'description' => ['en' => 'Send payment to this bKash number, then upload the completed payment screenshot.', 'bn' => 'এই বিকাশ নম্বরে পেমেন্ট করে সম্পন্ন পেমেন্টের স্ক্রিনশট আপলোড করুন।', 'ar' => 'أرسل الدفعة إلى رقم bKash هذا، ثم ارفع لقطة شاشة الدفع المكتمل.'],
                'payment_number' => '01575130424',
                'requires_proof' => true,
                'is_active' => true,
                'sort_order' => 30,
            ],
            [
                'code' => 'nagad',
                'name' => ['en' => 'Nagad', 'bn' => 'নগদ', 'ar' => 'Nagad'],
                'description' => ['en' => 'Send payment to this Nagad number, then upload the completed payment screenshot.', 'bn' => 'এই নগদ নম্বরে পেমেন্ট করে সম্পন্ন পেমেন্টের স্ক্রিনশট আপলোড করুন।', 'ar' => 'أرسل الدفعة إلى رقم Nagad هذا، ثم ارفع لقطة شاشة الدفع المكتمل.'],
                'payment_number' => '01575130424',
                'requires_proof' => true,
                'is_active' => true,
                'sort_order' => 40,
            ],
            [
                'code' => 'bank',
                'name' => ['en' => 'Bank', 'bn' => 'ব্যাংক', 'ar' => 'بنك'],
                'description' => ['en' => 'Pay through a bank transfer.', 'bn' => 'ব্যাংক ট্রান্সফারের মাধ্যমে পেমেন্ট করুন।', 'ar' => 'ادفع عبر التحويل البنكي.'],
                'is_active' => false,
                'sort_order' => 50,
            ],
        ] as $attributes) {
            PaymentMethod::query()->firstOrCreate(
                ['code' => $attributes['code']],
                $attributes,
            );
        }
    }
}
