<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    protected $model = ActivityLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),

            'company_id' => Company::factory(),

            'action' => fake()->randomElement([
                'company.created',
                'company.approved',
                'listing.created',
                'demand.created',
                'offer.created',
                'offer.accepted',
                'reservation.created',
                'order.completed',
            ]),

            'subject_type' => null,
            'subject_id' => null,

            'properties' => [
                'source' => 'factory',
            ],

            'ip_address' => fake()->ipv4(),

            'user_agent' => fake()->userAgent(),
        ];
    }
}
