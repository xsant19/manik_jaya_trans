<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\RentalBookingController;
use App\Http\Controllers\Admin\TourPackageController;
use App\Http\Controllers\Admin\TourBookingController;
use App\Http\Controllers\Admin\AirportTransferController;
use App\Http\Controllers\Admin\TransferBookingController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| Semua route admin memakai prefix `/admin`
| dan dilindungi middleware `auth` + `admin`
|
| Pastikan Anda membuat middleware Admin:
| php artisan make:middleware AdminMiddleware
|
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');


    /*
    |--------------------------------------------------------------------------
    | VEHICLES (CRUD Kendaraan)
    |--------------------------------------------------------------------------
    */
    Route::resource('vehicles', VehicleController::class);


    /*
    |--------------------------------------------------------------------------
    | DRIVERS (CRUD Supir)
    |--------------------------------------------------------------------------
    */
    Route::resource('drivers', DriverController::class);


    /*
    |--------------------------------------------------------------------------
    | RENTAL BOOKINGS
    |--------------------------------------------------------------------------
    */
    Route::get('rental-bookings', [RentalBookingController::class, 'index'])
        ->name('admin.rentals.index');

    Route::get('rental-bookings/{id}', [RentalBookingController::class, 'show'])
        ->name('admin.rentals.show');

    Route::put('rental-bookings/{id}/status', [RentalBookingController::class, 'updateStatus'])
        ->name('admin.rentals.status');

    Route::put('rental-bookings/{id}/assign-driver', [RentalBookingController::class, 'assignDriver'])
        ->name('admin.rentals.assignDriver');


    /*
    |--------------------------------------------------------------------------
    | TOUR PACKAGES (CRUD Paket Tour)
    |--------------------------------------------------------------------------
    */
    Route::resource('tour-packages', TourPackageController::class);


    /*
    |--------------------------------------------------------------------------
    | TOUR BOOKINGS
    |--------------------------------------------------------------------------
    */
    Route::get('tour-bookings', [TourBookingController::class, 'index'])
        ->name('admin.tourBookings.index');

    Route::get('tour-bookings/{id}', [TourBookingController::class, 'show'])
        ->name('admin.tourBookings.show');

    Route::put('tour-bookings/{id}/status', [TourBookingController::class, 'updateStatus'])
        ->name('admin.tourBookings.status');


    /*
    |--------------------------------------------------------------------------
    | AIRPORT TRANSFER ROUTES (CRUD)
    |--------------------------------------------------------------------------
    */
    Route::resource('airport-transfers', AirportTransferController::class);


    /*
    |--------------------------------------------------------------------------
    | AIRPORT TRANSFER BOOKINGS
    |--------------------------------------------------------------------------
    */
    Route::get('transfer-bookings', [TransferBookingController::class, 'index'])
        ->name('admin.transferBookings.index');

    Route::get('transfer-bookings/{id}', [TransferBookingController::class, 'show'])
        ->name('admin.transferBookings.show');

    Route::put('transfer-bookings/{id}/status', [TransferBookingController::class, 'updateStatus'])
        ->name('admin.transferBookings.status');

});
