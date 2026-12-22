<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDemandRequest;
use App\Models\Demand;
use App\Models\Product;
use App\Services\DemandService;
use Illuminate\Http\Request;
use Inertia\Response;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class DemandController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private readonly DemandService $demandService
    ) {}
    public function index(Request $request):Response
    {
        $company = $request->user()->company;
        return inertia("Demands/Index",[
            'demands'=>$this->demandService->getForCompany($company)
        ]);
    }

    public function create(Request $request): Response
    {
        $company = $request->user()->company;

        return inertia('Demands/Create', [
            'products' => $this->demandService->getAvailableProducts(),
        ]);
    }


    public function store(StoreDemandRequest $request) {
        $company = $request->user()->company;

        $demand = $this->demandService->create(
            $company,
            $request->validated()
        );

        return redirect()
            ->route('demands.show', $demand)
            ->with('success', 'Talep başarıyla oluşturuldu.');
    }
    public function show(Request $request,Demand $demand): Response
    {
        $this->authorize("view",$demand);
        $demand->load([
            'product',
            'offers',
        ]);
        return inertia('Demands/Show', [
            'demand' => $demand,
            'canOffer' =>
                $request->user()->company_id !== $demand->company_id,
        ]);
    }
}
