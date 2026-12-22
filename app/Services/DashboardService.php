<?php

namespace App\Services;

use App\Models\Company;

class DashboardService
{
    public function getStats(Company $company): ?array
    {

        $openDemands = $company->demands()
            ->where('status', 'open')
            ->count();

        $pendingOffers = $company->demands()
            ->whereHas('offers', function ($query) {
                $query->where('status', 'open');
            })
            ->withCount([
                'offers as pending_offers_count' => function ($query) {
                    $query->where('status', 'open');
                },
            ])
            ->get()
            ->sum('pending_offers_count');

        $activeOrders = $company->buyerOrders()
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count()
            +
            $company->sellerOrders()
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count();

        $completedOrders = $company->buyerOrders()
                ->where('status', 'completed')
                ->whereMonth('completed_at', now()->month)
                ->whereYear('completed_at', now()->year)
                ->count()
            +
            $company->sellerOrders()
                ->where('status', 'completed')
                ->whereMonth('completed_at', now()->month)
                ->whereYear('completed_at', now()->year)
                ->count();

        return [
            'open_demands' => $openDemands,
            'pending_offers' => $pendingOffers,
            'active_orders' => $activeOrders,
            'completed_orders' => $completedOrders,
        ];
    }
}
