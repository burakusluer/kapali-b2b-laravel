<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    protected $model = Offer::class;

    public function definition(): array
    {
        return [
            'demand_id' => Demand::factory(),

            'company_id' => Company::factory()->approved(),

            'quantity' => fake()->randomFloat(3, 1, 500),

            'unit_price' => fake()->randomFloat(2, 100, 100000),

//            'expires_at' => now()->addBusinessDays(1),
            'expires_at' => now()->addDay(),

            'status' => 'pending',
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn () => [
            'status' => 'accepted',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => 'rejected',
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
