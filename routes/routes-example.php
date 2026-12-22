<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard.index')->name('dashboard');

Route::view('/talepler', 'demands.index')->name('demands.index');
Route::view('/talepler/yeni', 'demands.create')->name('demands.create');
Route::view('/talepler/{id}', 'demands.show')->name('demands.show');

Route::view('/teklifler', 'offers.index')->name('offers.index');
Route::view('/siparisler', 'orders.index')->name('orders.index');

Route::view('/admin/firma-onaylari', 'admin.companies')->name('admin.companies');
