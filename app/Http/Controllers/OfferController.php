<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferRequest;
use App\Models\Demand;
use App\Models\Offer;
use App\Services\OfferService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    use AuthorizesRequests;
    public function __construct(private readonly OfferService $offerService) {}
    public function index(Request $request)
    {
        $company = $request->user()->company;

        return inertia('Offers/Index', [
            'offers' => $this->offerService
                ->getForCompany($company),
        ]);
    }
    public function store(StoreOfferRequest $request, Demand $demand) {
        $this->authorize('create', [
            Offer::class,
            $demand,
        ]);

        $company = $request->user()->company;

        $this->offerService->create(
            $company,
            $demand,
            $request->validated()
        );

        return redirect()
            ->route('demands.show', $demand)
            ->with('success', 'Teklifiniz başarıyla oluşturuldu.');
    }
    public function accept(Offer $offer)
    {
        $this->authorize('accept', $offer);

        $this->offerService->accept($offer);

        return back()
            ->with('success', 'Teklif kabul edildi.');
    }

    public function reject(Offer $offer)
    {
        $this->authorize('reject', $offer);

        $this->offerService->reject($offer);

        return back()
            ->with('success', 'Teklif reddedildi.');
    }
}
