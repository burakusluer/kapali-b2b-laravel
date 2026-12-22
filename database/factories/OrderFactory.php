<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $quantity = fake()->randomFloat(3, 1, 500);
        $unitPrice = fake()->randomFloat(2, 100, 100000);

        return [
            'reservation_id' => Reservation::factory(),

            'buyer_company_id' => Company::factory()->approved(),

            'seller_company_id' => Company::factory()->approved(),

            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_amount' => round($quantity * $unitPrice, 2),

            'status' => 'active',

            'completed_at' => null,
            'cancelled_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }
}
