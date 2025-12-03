<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalBooking;
use App\Models\Driver;
use Illuminate\Http\Request;

class RentalBookingController extends Controller
{
    public function index()
    {
        return view('admin.rentals.index', [
            'bookings' => RentalBooking::with('user','vehicle','driver')->latest()->get()
        ]);
    }

    public function show($id)
    {
        $booking = RentalBooking::with('user','vehicle','driver')->findOrFail($id);
        $drivers = Driver::where('status','available')->get();

        return view('admin.rentals.show', compact('booking','drivers'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = RentalBooking::findOrFail($id);

        $booking->booking_status = $request->status;
        $booking->save();

        return back()->with('success', 'Status updated.');
    }

    public function assignDriver(Request $request, $id)
    {
        $booking = RentalBooking::findOrFail($id);

        $driver = Driver::findOrFail($request->driver_id);

        $booking->driver_id = $driver->id;
        $booking->save();

        // update status driver
        $driver->update(['status' => 'on_trip']);

        return back()->with('success', 'Driver assigned.');
    }
}
