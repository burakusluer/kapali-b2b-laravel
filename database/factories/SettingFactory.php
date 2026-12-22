<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(3),

            'value' => fake()->randomElement([
                '1',
                '30',
                'true',
                'false',
            ]),

            'type' => 'string',

            'description' => fake()->sentence(),
        ];
    }
}
