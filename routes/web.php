<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\WelcomeController;

/*
|--------------------------------------------------------------------------
| User Area
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/', [WelcomeController::class, 'index']);

Route::view('/tentang', 'tentang');
Route::view('/kontak', 'contact');
Route::view('/profil', 'profil');
Route::view('/katalog', 'katalog');
Route::view('/bantuan', 'bantuan');

Route::get('/event/1', [EventController::class, 'show'])
    ->name('events.show');

Route::get('/checkout', [EventController::class, 'checkout'])
    ->name('checkout');

Route::get('/my-ticket', [EventController::class, 'ticket'])
    ->name('ticket');

/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('events', EventAdminController::class);

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories');

    Route::get('/transactions', function () {
    return view('admin.transactions');
    })->name('transactions.index');

    Route::resource('categories', CategoryController::class);

    Route::resource('partners', PartnerController::class);
});