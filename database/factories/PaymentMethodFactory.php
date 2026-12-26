<?php

namespace Database\Factories;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->slug(2, '_'),
            'name' => [
                'en' => fake()->words(2, true),
                'bn' => 'পেমেন্ট পদ্ধতি',
                'ar' => 'طريقة الدفع',
            ],
            'description' => [
                'en' => fake()->sentence(),
                'bn' => 'পেমেন্টের নির্দেশনা',
                'ar' => 'تعليمات الدفع',
            ],
            'payment_number' => null,
            'qr_image_path' => null,
            'requires_proof' => false,
            'is_active' => true,
            'sort_order' => 100,
        ];
    }
}
