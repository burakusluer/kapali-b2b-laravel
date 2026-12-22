<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Offer;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        $quantity = fake()->randomFloat(3, 1, 500);
        $unitPrice = fake()->randomFloat(2, 100, 100000);

        return [
            'offer_id' => Offer::factory()->accepted(),

            'demand_id' => Demand::factory(),

            'buyer_company_id' => Company::factory()->approved(),

            'seller_company_id' => Company::factory()->approved(),

            'quantity' => $quantity,
            'unit_price' => $unitPrice,

            'reserved_at' => now(),

            'expires_at' => now()->addMinutes(30),

            'status' => 'active',
        ];
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'status' => 'expired',
            'expires_at' => now()->subMinute(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => 'completed',
        ]);
    }
}
