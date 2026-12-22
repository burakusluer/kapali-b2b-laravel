<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Sanction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sanction>
 */
class SanctionFactory extends Factory
{
    protected $model = Sanction::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),

            'admin_user_id' => User::factory(),

            'type' => fake()->randomElement([
                'warning',
                'suspension',
                'permanent_ban',
            ]),

            'reason' => fake()->sentence(),

            'starts_at' => now(),

            'ends_at' => fake()->optional()->dateTimeBetween(
                '+1 day',
                '+30 days'
            ),
        ];
    }

    public function permanent(): static
    {
        return $this->state(fn () => [
            'type' => 'permanent_ban',
            'ends_at' => null,
        ]);
    }
}
