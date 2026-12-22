<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class DemandService
{
    public function getForCompany(Company $company): Collection
    {
        return Demand::query()
            ->with([
                'product.category',
            ])
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->get();
    }
    public function getAvailableProducts()
    {
        return Product::query()
            ->with('category')
            ->orderBy('name')
            ->get();
    }
    public function create(Company $company, array   $data): Demand
    {
        return $company->demands()->create([
            ...$data,
            'status' => 'open',
        ]);
    }
}
