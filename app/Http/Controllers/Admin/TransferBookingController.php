<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransferBooking;

class TransferBookingController extends Controller
{
    public function index()
    {
        return view('admin.transferBookings.index', [
            'bookings' => TransferBooking::with('user','route')->latest()->get()
        ]);
    }

    public function show($id)
    {
        $booking = TransferBooking::with('user','route')->findOrFail($id);
        return view('admin.transferBookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = TransferBooking::findOrFail($id);

        $booking->status = $request->status;
        $booking->save();

        return back()->with('success', 'Status updated.');
    }
}
