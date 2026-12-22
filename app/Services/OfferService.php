<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Offer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;
use App\Models\Reservation;
use App\Services\ActivityLogService;
class OfferService
{
    protected ActivityLogService $activityLogService;
    public function __construct(private readonly ReservationService $reservationService,ActivityLogService $activityLogService) {
        $this->activityLogService = $activityLogService;
    }
    public function getForCompany(Company $company): Collection
    {
        return Offer::query()
            ->with([
                'demand.product',
                'company',
            ])
            ->where(function ($query) use ($company) {
                $query
                    ->where('company_id', $company->id)
                    ->orWhereHas(
                        'demand',
                        fn($query) => $query->where(
                            'company_id',
                            $company->id
                        )
                    );
            })
            ->latest()
            ->get();
    }

    public function create(Company $company, Demand  $demand, array   $data): Offer
    {
        return DB::transaction(function () use (
            $company,
            $demand,
            $data
        ) {
            $expiresAt = now()->addDay();

            while ($expiresAt->isWeekend()) {
                $expiresAt->addDay();
            }
            $offer= $demand->offers()->create([
                'company_id' => auth()->user()->company_id,
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
                'status' => 'open',
                'expires_at' => $expiresAt,
            ]);

            $this->activityLogService->log(
                'offer_created',
                $offer,
                [
                    'demand_id' => $demand->id,
                    'quantity' => $offer->quantity,
                    'unit_price' => $offer->unit_price,
                ]
            );

            return $offer;

        });

    }

    /**
     * @throws Throwable
     */
    public function accept(Offer $offer): Offer
    {
        return DB::transaction(function () use ($offer) {

            if ($offer->status !== 'open') {
                abort(422, 'Bu teklif artık aktif değil.');
            }

            if ($offer->expires_at && $offer->expires_at->isPast()) {
                $offer->update([
                    'status' => 'expired',
                ]);

                abort(422, 'Bu teklifin süresi dolmuş.');
            }

            $offer->update([
                'status' => 'accepted',
            ]);
            $this->activityLogService->log(
                'offer_accepted',
                $offer,
                [
                    'demand_id' => $offer->demand_id,
                    'quantity' => $offer->quantity,
                    'unit_price' => $offer->unit_price,
                ]
            );
            $this->reservationService->create(
                auth()->user(),
                $offer,
                ['quantity' => $offer->quantity]
            );

            return $offer->fresh();
        });
    }

    public function reject(Offer $offer): Offer
    {

        $offer->update([
            'status' => 'rejected',
        ]);
        $this->activityLogService->log(
            'offer_rejected',
            $offer
        );
        return $offer->fresh();
    }
}
