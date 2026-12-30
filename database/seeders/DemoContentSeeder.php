<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Ayesha Rahman',
                'email' => 'ayesha.demo@example.com',
                'phone' => '01700000001',
                'division' => 'Dhaka',
                'district' => 'Dhaka',
                'area_name' => 'Dhanmondi',
                'house_street' => 'House 12, Road 7',
            ],
            [
                'name' => 'Tanvir Hasan',
                'email' => 'tanvir.demo@example.com',
                'phone' => '01800000002',
                'division' => 'Chattogram',
                'district' => 'Chattogram',
                'area_name' => 'GEC Circle',
                'house_street' => 'House 24, Road 3',
            ],
            [
                'name' => 'Nusrat Jahan',
                'email' => 'nusrat.demo@example.com',
                'phone' => '01900000003',
                'division' => 'Sylhet',
                'district' => 'Sylhet',
                'area_name' => 'Zindabazar',
                'house_street' => 'House 8, East Road',
            ],
        ];

        foreach ($customers as $customer) {
            $user = User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    ...$customer,
                    'password' => Hash::make('Demo1234!'),
                    'email_verified_at' => now(),
                ],
            );
            $user->forceFill(['role' => 'customer'])->save();
        }

        foreach ([
            [
                'question' => 'Do demo accounts receive real orders?',
                'answer' => 'No. Demo accounts and data are for previewing the storefront and dashboard experience.',
                'sort_order' => 10,
            ],
            [
                'question' => 'How can I try the shopping flow?',
                'answer' => 'Sign in with a demo customer account, browse products, add items to your cart, and complete checkout.',
                'sort_order' => 11,
            ],
        ] as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                [...$faq, 'is_active' => true],
            );
        }

        Coupon::updateOrCreate(
            ['code' => 'WELCOME10'],
            [
                'name' => 'Welcome discount',
                'type' => 'percentage',
                'value' => 10,
                'minimum_order' => 5000,
                'maximum_discount' => 5000,
                'usage_limit' => 100,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ],
        );

        foreach ([
            'ayesha.demo@example.com',
            'tanvir.demo@example.com',
            'demo.news@example.com',
        ] as $email) {
            NewsletterSubscriber::updateOrCreate(
                ['email' => $email],
                [
                    'subscribed_at' => now(),
                    'unsubscribed_at' => null,
                ],
            );
        }

        $reviewSamples = [
            'CBP14-001' => [
                'title' => 'Excellent build quality',
                'body' => 'Fast, lightweight, and perfect for everyday work and meetings.',
                'rating' => 5,
            ],
            'PWA-003' => [
                'title' => 'Great sound and comfort',
                'body' => 'The headphones are comfortable and the active noise cancellation works well.',
                'rating' => 5,
            ],
            'PS5-005' => [
                'title' => 'Smooth gaming experience',
                'body' => 'Quick delivery and a great console for multiplayer and cinematic games.',
                'rating' => 4,
            ],
        ];

        $ayesha = User::where('email', 'ayesha.demo@example.com')->first();
        $tanvir = User::where('email', 'tanvir.demo@example.com')->first();

        foreach ($reviewSamples as $sku => $sample) {
            $product = Product::where('sku', $sku)->first();
            $reviewer = $sku === 'PS5-005' ? $tanvir : $ayesha;

            if ($product === null || $reviewer === null) {
                continue;
            }

            ProductReview::updateOrCreate(
                [
                    'user_id' => $reviewer->id,
                    'product_id' => $product->id,
                ],
                [
                    ...$sample,
                    'is_approved' => true,
                ],
            );
        }
    }
}
