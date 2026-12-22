<?php

namespace App\Http\Controllers;

use App\Models\CompanyDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;


class CompanyDocumentController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        return Inertia::render('Documents/Index', [
            'documents' => $company->documents()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $user = auth()->user();

        abort_if(!$user->company, 403);

        $file = $request->file('file');

        $path = $file->store(
            'company-documents/' . $user->company_id,
            'public'
        );

        CompanyDocument::create([
            'company_id' => $user->company_id,
            'type' => $request->type,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Evraklarınız alındı, yetkili inceleyip geri dönüş yapacaktır.');
    }
}
