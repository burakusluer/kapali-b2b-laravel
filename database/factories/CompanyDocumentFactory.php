<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\CompanyDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyDocument>
 */
class CompanyDocumentFactory extends Factory
{
    protected $model = CompanyDocument::class;

    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),

            'type' => fake()->randomElement([
                'tax_certificate',
                'authorization_document',
                'trade_registry',
            ]),

            'file_path' => 'company-documents/' . fake()->uuid() . '.pdf',
            'original_name' => fake()->word() . '.pdf',

            'status' => 'pending',

            'reviewed_at' => null,
            'reviewed_by' => null,
            'rejection_reason' => null,
        ];
    }

    public function approved(User $user): static
    {
        return $this->state(fn () => [
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
        ]);
    }

    public function rejected(User $user): static
    {
        return $this->state(fn () => [
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $user->id,
            'rejection_reason' => fake()->sentence(),
        ]);
    }
}
