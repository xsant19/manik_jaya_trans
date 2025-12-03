<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\TourBooking;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index($locale)
    {
        // app()->setLocale($locale);
        return view('front.tours.index', [
            'tours' => TourPackage::all(),
            'locale' => $locale
        ]);
    }

    public function show($locale, TourPackage $tour)
    {
        // app()->setLocale($locale);
        return view('front.tours.show', compact('tour', 'locale'));
    }

    public function book(Request $request, $locale)
    {
        $data = $request->validate([
            'package_id' => 'required',
            'date' => 'required|date',
        ]);

        $package = TourPackage::findOrFail($data['package_id']);

        $booking = TourBooking::create([
            'user_id' => auth()->id(),
            'package_id' => $data['package_id'],
            'date' => $data['date'],
            'total_price' => $package->price,
        ]);

        return redirect("/$locale/payment/" . $booking->id);
    }
}
