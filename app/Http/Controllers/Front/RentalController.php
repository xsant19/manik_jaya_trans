<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\RentalBooking;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index($locale)
    {
        // app()->setLocale($locale);
        return view('front.rentals.index', [
            'vehicles' => Vehicle::all(),
            'locale' => $locale
        ]);
    }

    public function show($locale, Vehicle $vehicle)
    {
        // app()->setLocale($locale);
        return view('front.rentals.show', compact('vehicle', 'locale'));
    }

    public function book(Request $request, $locale)
    {
        $data = $request->validate([
            'vehicle_id' => 'required',
            'date' => 'required|date',
            'start_time' => 'required',
            'duration_type' => 'required',
            'pickup_location' => 'required',
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        $data['user_id'] = auth()->id();

        $data['total_price'] =
            $data['duration_type'] === 'full_day'
            ? $vehicle->price_full_day
            : $vehicle->price_half_day;

        $booking = RentalBooking::create($data);

        return redirect("/$locale/payment/" . $booking->id);
    }
}
