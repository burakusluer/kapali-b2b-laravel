<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Demand>
 */
class DemandFactory extends Factory
{
    protected $model = Demand::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory()->approved(),
            'product_id' => Product::factory(),

            'quantity' => fake()->randomFloat(3, 1, 1000),

            'unit_price' => fake()->randomFloat(2, 100, 100000),

            'expires_at' => now()->addDay(),

            'description' => fake()->optional()->sentence(),

            'status' => 'open',
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => 'closed',
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status' => 'expired',
            'expires_at' => now()->subHour(),
        ]);
    }
}
