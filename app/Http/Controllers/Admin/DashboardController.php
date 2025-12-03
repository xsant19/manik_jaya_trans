<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalBooking;
use App\Models\TourBooking;
use App\Models\TransferBooking;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalRentals'  => RentalBooking::count(),
            'totalTours'    => TourBooking::count(),
            'totalTransfers'=> TransferBooking::count(),
            'vehiclesCount' => Vehicle::count(),
            'income'        => RentalBooking::where('payment_status', 'paid')->sum('total_price')
                                + TourBooking::where('status','paid')->sum('total_price')
                                + TransferBooking::where('status','paid')->sum('total_price')
        ]);
    }
}
