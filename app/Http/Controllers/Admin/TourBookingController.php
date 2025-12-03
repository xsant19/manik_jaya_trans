<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourBooking;
use Illuminate\Http\Request;

class TourBookingController extends Controller
{
    public function index()
    {
        return view('admin.tourBookings.index', [
            'bookings' => TourBooking::with('user','package')->latest()->get()
        ]);
    }

    public function show($id)
    {
        $booking = TourBooking::with('user','package')->findOrFail($id);
        return view('admin.tourBookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = TourBooking::findOrFail($id);

        $booking->status = $request->status;
        $booking->save();

        return back()->with('success', 'Status updated.');
    }
}
