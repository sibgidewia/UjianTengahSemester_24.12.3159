<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\PartnerController as PartnerAdminController;

Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class,'index'])
        ->name('dashboard');

    // Events
    Route::resource('events', EventAdminController::class);

    Route::resource('categories', CategoryController::class);

    // Partners
    Route::resource('partner', PartnerAdminController::class);

    // Transactions
    Route::get('/transactions',
        [DashboardController::class,'indexTransaction'])
        ->name('transactions.index');

    // Optional
    Route::get('/events-dashboard',
        [DashboardController::class,'indexEvent'])
        ->name('events.dashboard');
});


// User Area
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/event/1',
    [EventController::class,'show'])
    ->name('events.show');

Route::get('/checkout',
    [EventController::class,'checkout'])
    ->name('checkout');

Route::get('/my-ticket',
    [EventController::class, 'ticket'])
    ->name('ticket');