<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\RentalController;
use App\Http\Controllers\Front\TourController;
use App\Http\Controllers\Front\TransferController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\RentalBookingController;
use App\Http\Controllers\Admin\TourPackageController;
use App\Http\Controllers\Admin\TourBookingController;
use App\Http\Controllers\Admin\TransferBookingController;

use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Bilingual Route Group
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/id');
});

// Prefix bahasa: /id atau /en
Route::prefix('{locale}')
    ->middleware(\App\Http\Middleware\SetLocale::class)
    ->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');

    // RENTAL
    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::get('/rentals/{vehicle}', [RentalController::class, 'show'])->name('rentals.show');
    Route::post('/rentals/book', [RentalController::class, 'book'])->name('rentals.book');

    // TOUR
    Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
    Route::get('/tours/{tour}', [TourController::class, 'show'])->name('tours.show');
    Route::post('/tours/book', [TourController::class, 'book'])->name('tours.book');

    // AIRPORT TRANSFER
    Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
    Route::post('/transfers/book', [TransferController::class, 'book'])->name('transfers.book');

    // PAYMENT
    Route::get('/payment/{id}', [PaymentController::class, 'pay'])->name('payment.pay');
});


// CALLBACK MIDTRANS (tidak pakai bilingual)
Route::post('/midtrans/callback', [PaymentController::class, 'callback']);
