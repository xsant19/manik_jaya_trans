<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AirportTransfer;
use App\Models\TransferBooking;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index($locale)
    {
        // app()->setLocale($locale);
        return view('front.transfers.index', [
            'routes' => AirportTransfer::all(),
            'locale' => $locale
        ]);
    }

    public function book(Request $request, $locale)
    {
        $data = $request->validate([
            'transfer_id' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'pickup_location' => 'required',
        ]);

        $route = AirportTransfer::findOrFail($data['transfer_id']);

        $booking = TransferBooking::create([
            'user_id' => auth()->id(),
            'transfer_id' => $data['transfer_id'],
            'date' => $data['date'],
            'time' => $data['time'],
            'pickup_location' => $data['pickup_location'],
            'total_price' => $route->price,
        ]);

        return redirect("/$locale/payment/" . $booking->id);
    }
}
