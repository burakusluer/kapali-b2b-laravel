<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Companies/Index', [
            'companies' => Company::latest()->get(),
        ]);
    }

    public function approve(Company $company)
    {
        $company->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back();
    }

    public function reject(Company $company)
    {
        $company->update([
            'status' => 'rejected',
        ]);

        return back();
    }
}
