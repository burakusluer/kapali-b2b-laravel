<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use App\Services\ActivityLogService;
class OrderService
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    public function getForCompany(Company $company): Collection
    {
        return Order::query()
            ->with([
                'reservation.offer.demand.product',
                'buyerCompany',
                'sellerCompany',
            ])
            ->where(function ($query) use ($company) {
                $query
                    ->where('buyer_company_id', $company->id)
                    ->orWhere('seller_company_id', $company->id);
            })
            ->latest()
            ->get();
    }

    public function complete(Order $order): Order
    {
        $order->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        $this->activityLogService->log(
            'order_completed',
            $order
        );
        return $order->fresh();
    }

    public function cancel(Order $order): Order
    {
        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
        $this->activityLogService->log(
            'order_cancelled',
            $order
        );
        return $order->fresh();
    }
}
