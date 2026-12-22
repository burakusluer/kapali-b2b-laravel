<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyDocument;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Sanction;

class AdminController extends Controller
{

    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }
    public function companies()
    {
        $companies = Company::with('user')
            ->latest()
            ->get();

        return inertia('Admin/Companies', [
            'companies' => $companies,
        ]);
    }

    public function company(Company $company)
    {
        $company->load(['user','documents']);

        return inertia('Admin/Company', [
            'company' => $company,
        ]);
    }


    public function approveDocument(
        Company $company,
        CompanyDocument $document
    ) {
        $document->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'rejection_reason' => null,
        ]);
        $this->activityLogService->log(
            'document_approved',
            $document,
            [
                'company_id' => $company->id,
                'document_type' => $document->type,
            ]
        );
        return back();
    }

    public function rejectDocument(
        Company $company,
        CompanyDocument $document
    ) {
        $document->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);
        $this->activityLogService->log(
            'document_rejected',
            $document,
            [
                'company_id' => $company->id,
                'document_type' => $document->type,
            ]
        );
        return back();
    }

    public function approve(Company $company)
    {
        $company->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        $this->activityLogService->log(
            'company_approved',
            $company
        );

        return redirect()->route('admin.companies');
    }

    public function reject(Company $company)
    {
        $company->update([
            'status' => 'rejected',
        ]);
        $this->activityLogService->log(
            'company_rejected',
            $company
        );
        return redirect()->route('admin.companies');
    }

    public function viewDocument(Company $company, CompanyDocument $document)
    {
        abort_unless($document->company_id === $company->id, 404);

        $disk = Storage::disk('public');

        abort_unless($disk->exists($document->file_path), 404);

        $path = $disk->path($document->file_path);

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
            'Content-Disposition' => 'inline; filename="' . $document->original_name . '"',
        ]);
    }

    public function suspend(Company $company)
    {
        $company->update([
            'status' => 'suspended',
            'suspended_at' => now(),
        ]);
        $this->activityLogService->log(
            'company_suspended',
            $company
        );
        Sanction::create([
            'company_id' => $company->id,
            'type' => 'suspension',
            'reason' => 'Admin tarafından askıya alındı.',
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Firma askıya alındı.');
    }

    public function ban(Company $company)
    {
        $company->update([
            'status' => 'banned',
            'banned_at' => now(),
        ]);
        $this->activityLogService->log(
            'company_banned',
            $company
        );
        Sanction::create([
            'company_id' => $company->id,
            'type' => 'ban',
            'reason' => 'Admin tarafından kalıcı olarak yasaklandı.',
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Firma kalıcı olarak yasaklandı.');
    }
}
