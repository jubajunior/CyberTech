<?php

namespace Database\Factories;

use App\Models\CustomerStory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerStory>
 */
class CustomerStoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'slug' => fake()->unique()->slug(),
            'customer_name' => fake()->name(),
            'product_name' => fake()->words(3, true),
            'body' => fake()->paragraphs(3, true),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}
