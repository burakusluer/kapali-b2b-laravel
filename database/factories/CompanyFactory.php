<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Kuyumculuk',
            'tax_number' => fake()->unique()->numerify('##########'),
            'tax_office' => fake()->city(),

            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->companyEmail(),
            'address' => fake()->address(),

            'status' => 'pending',

            'approved_at' => null,
            'approved_by' => null,

            'suspended_at' => null,
            'banned_at' => null,
        ];
    }
    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => 'pending',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => 'approved',
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => 'rejected',
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn () => [
            'status' => 'suspended',
            'suspended_at' => now(),
        ]);
    }

    public function banned(): static
    {
        return $this->state(fn () => [
            'status' => 'banned',
            'banned_at' => now(),
        ]);
    }
}
