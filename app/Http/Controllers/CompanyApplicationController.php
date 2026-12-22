<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyDocument;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyApplicationController extends Controller
{
    public function show(string $token)
    {
        $company = Company::where('application_token', $token)->firstOrFail();

        return Inertia::render('Application/Show', [
            'company' => $company,
            'documents' => $company->documents()->latest()->get(),
        ]);
    }

    public function uploadDocument(Request $request, string $token)
    {
        $company = Company::where('application_token', $token)->firstOrFail();

        $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('file');

        $path = $file->store(
            'company-documents/' . $company->id,
            'public'
        );

        CompanyDocument::create([
            'company_id' => $company->id,
            'type' => $request->type,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Evrak yüklendi.');
    }
}
