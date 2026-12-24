<?php

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CompanyApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyDocumentController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth','admin'])->group(function () {

    Route::get('/admin/firma/{company}', [AdminController::class, 'company'])
        ->name('admin.company');

    Route::patch('/admin/firma/{company}/approve', [AdminController::class, 'approve'])
        ->name('admin.companies.approve');

    Route::patch('/admin/firma/{company}/reject', [AdminController::class, 'reject'])
        ->name('admin.companies.reject');

    Route::patch('/admin/firma/{company}/document/{document}/approve',
        [AdminController::class, 'approveDocument']
    )->name('admin.document.approve');

    Route::patch('/admin/firma/{company}/document/{document}/reject',
        [AdminController::class, 'rejectDocument']
    )->name('admin.document.reject');

    Route::patch('/admin/firma/{company}/suspend',
        [AdminController::class, 'suspend']
    )->name('admin.companies.suspend');

    Route::patch('/admin/firma/{company}/ban',
        [AdminController::class, 'ban']
    )->name('admin.companies.ban');

    Route::get('/admin/firma-onaylari', [AdminController::class,"companies"])->name('admin.companies');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class,"index"])->name('dashboard');

    Route::get('/siparisler', [OrderController::class, 'index'])
        ->name('orders.index')->name("orders.index");

    Route::get('/orders', [OrderController::class, 'index'])
        ->name("orders.index.en");

    Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])
        ->name('orders.complete');

    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->name('orders.cancel');


    Route::get('/demands', [DemandController::class, 'index'])
        ->name('demands.index');

    Route::get('/demands/create', [DemandController::class, 'create'])
        ->name('demands.create');

    Route::post('/demands', [DemandController::class, 'store'])
        ->name('demands.store');

    Route::get('/demands/{demand}', [DemandController::class, 'show'])
        ->name('demands.show.en');

    Route::get('/offers', [OfferController::class, 'index'])
        ->name('offers.index.en');

    Route::post('/demands/{demand}/offers', [OfferController::class, 'store'])
        ->name('offers.store');

    Route::patch('/offers/{offer}/accept', [OfferController::class, 'accept'])
        ->name('offers.accept');

    Route::patch('/offers/{offer}/reject', [OfferController::class, 'reject'])
        ->name('offers.reject');


    Route::get('/companies', [CompanyController::class, 'index'])
        ->name('companies.index');

    Route::patch('/companies/{company}/approve', [CompanyController::class, 'approve'])
        ->name('companies.approve');

    Route::patch('/companies/{company}/reject', [CompanyController::class, 'reject'])
        ->name('companies.reject');



    Route::get(
        '/admin/firma/{company}/document/{document}/view',
        [AdminController::class, 'viewDocument']
    )->name('admin.document.view');

    Route::get('/firma/evraklar', [CompanyDocumentController::class, 'index'])
        ->name('documents.index');

    Route::post('/firma/evraklar', [CompanyDocumentController::class, 'store'])
        ->name('documents.store');



    Route::get('/ilanlar', [ListingController::class, 'index'])
        ->name('listings.index');

    Route::get('/ilanlar/olustur', [ListingController::class, 'create'])
        ->name('listings.create');

    Route::post('/ilanlar', [ListingController::class, 'store'])
        ->name('listings.store');

    Route::get('/ilanlar/{listing}/duzenle', [ListingController::class, 'edit'])
        ->name('listings.edit');

    Route::patch('/ilanlar/{listing}', [ListingController::class, 'update'])
        ->name('listings.update');

    Route::delete('/ilanlar/{listing}', [ListingController::class, 'destroy'])
        ->name('listings.destroy');
});

Route::get('/basvuru/{token}', [CompanyApplicationController::class, 'show'])
    ->name('application.show');

Route::post('/basvuru/{token}/evrak', [CompanyApplicationController::class, 'uploadDocument'])
    ->name('application.document.upload');

Route::get('/talepler/{id}', [DemandController::class,"show"])->name('demands.show');

Route::get('/teklifler', [OfferController::class,"index"])->name('offers.index');



Route::get('/logout', function (Request $request){
    // Log the user out of the application
    Auth::logout();
    return redirect("login");
})->name('logout.en');


require __DIR__.'/auth.php';
