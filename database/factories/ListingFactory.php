<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Listing;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory()->approved(),
            'product_id' => Product::factory(),

            'quantity' => fake()->randomFloat(3, 1, 1000),
            'unit_price' => fake()->randomFloat(2, 100, 100000),

            'available_from' => now(),
            'available_until' => now()->addDays(7),

            'description' => fake()->optional()->sentence(),

            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'status' => 'inactive',
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status' => 'expired',
            'available_until' => now()->subDay(),
        ]);
    }
}
