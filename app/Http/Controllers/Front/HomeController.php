<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\TourPackage;
use App\Models\AirportTransfer;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\App;

class HomeController extends Controller
{
    public function index()
    {
        $locale = App::currentLocale();

        return view('front.home', [
            'vehicles' => Vehicle::limit(3)->get(),
            'tours' => TourPackage::limit(3)->get(),
            'routes' => AirportTransfer::limit(3)->get(),
            'locale' => $locale
        ]);
    }
}
