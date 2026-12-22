<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogService;

class ReservationService
{
    protected ActivityLogService $activityLogService;
    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }
    public function create(User $user, Offer $offer, array $data): Reservation
    {
        return DB::transaction(function () use ($user, $offer, $data) {
            $reservation = Reservation::create([
                'offer_id' => $offer->id,
                'demand_id' => $offer->demand_id,

                'buyer_company_id' => $offer->demand->company_id,
                'seller_company_id' => $offer->company_id,

                'quantity' => $data['quantity'],
                'unit_price' => $offer->unit_price,

                'reserved_at' => now(),
                'expires_at' => now()->addMinutes(30),

                'status' => 'active',
            ]);
            $this->activityLogService->log(
                'reservation_created',
                $reservation,
                [
                    'offer_id' => $offer->id,
                    'quantity' => $reservation->quantity,
                    'unit_price' => $reservation->unit_price,
                ]
            );
           $order= Order::create([
                'reservation_id' => $reservation->id,
                'buyer_company_id' => $reservation->buyer_company_id,
                'seller_company_id' => $reservation->seller_company_id,
                'quantity' => $reservation->quantity,
                'unit_price' => $reservation->unit_price,
                'total_amount' => $reservation->quantity * $reservation->unit_price,
                'status' => 'active',
            ]);
            $this->activityLogService->log(
                'order_created',
                $order,
                [
                    'reservation_id' => $reservation->id,
                    'quantity' => $order->quantity,
                    'total_amount' => $order->total_amount,
                ]
            );
            return $reservation;
        });
    }
}
