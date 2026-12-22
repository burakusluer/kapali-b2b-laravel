<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index(Request $request)
    {
        $company = $request->user()->company ;
        $stats= $company ? $this->dashboardService->getStats($company) : null;
        return inertia('Dashboard', [
            'stats' => $stats,
        ]);
    }
}
