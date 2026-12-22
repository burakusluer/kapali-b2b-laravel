<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\OfferStatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfferStatusHistoryFactory extends Factory
{
    protected $model = OfferStatusHistory::class;

    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory(),

            'from_status' => 'pending',

            'to_status' => fake()->randomElement([
                'accepted',
                'rejected',
                'expired',
            ]),

            'changed_by' => null,

            'reason' => fake()->optional()->sentence(),
        ];
    }

    public function changedBy(User $user): static
    {
        return $this->state(fn () => [
            'changed_by' => $user->id,
        ]);
    }
}
