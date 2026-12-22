<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Product;
use App\Services\ActivityLogService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListingController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $listings = Listing::with([
            'product',
            'company',
        ])
            ->where('status', 'active')
            ->latest()
            ->get();

        return Inertia::render('Listings/Index', [
            'listings' => $listings,
        ]);
    }

    public function create()
    {
        return Inertia::render('Listings/Create', [
            'products' => Product::where('status', 'active')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(
        Request $request,
        ActivityLogService $activityLogService
    ) {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'gt:0'],
            'available_from' => ['nullable', 'date'],
            'available_until' => ['nullable', 'date', 'after_or_equal:available_from'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $listing = Listing::create([
            'company_id' => $request->user()->company_id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'available_from' => $request->available_from,
            'available_until' => $request->available_until,
            'description' => $request->description,
            'status' => 'active',
        ]);

        $activityLogService->log(
            'listing_created',
            $listing
        );

        return redirect()
            ->route('listings.index')
            ->with('success', 'İlan oluşturuldu.');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);

        return Inertia::render('Listings/Edit', [
            'listing' => $listing,
            'products' => Product::where('status', 'active')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(
        Request $request,
        Listing $listing,
        ActivityLogService $activityLogService
    ) {
        $this->authorize('update', $listing);

        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'gt:0'],
            'available_from' => ['nullable', 'date'],
            'available_until' => ['nullable', 'date', 'after_or_equal:available_from'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $listing->update([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'available_from' => $request->available_from,
            'available_until' => $request->available_until,
            'description' => $request->description,
        ]);

        $activityLogService->log(
            'listing_updated',
            $listing
        );

        return redirect()
            ->route('listings.index')
            ->with('success', 'İlan güncellendi.');
    }

    public function destroy(
        Listing $listing,
        ActivityLogService $activityLogService
    ) {
        $this->authorize('delete', $listing);

        $listing->delete();

        $activityLogService->log(
            'listing_deleted',
            $listing
        );

        return back()->with('success', 'İlan silindi.');
    }
}
