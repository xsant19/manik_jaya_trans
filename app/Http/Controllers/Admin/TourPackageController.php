<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class TourPackageController extends Controller
{
    public function index()
    {
        return view('admin.tours.index', [
            'tours' => TourPackage::all()
        ]);
    }

    public function create()
    {
        return view('admin.tours.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'duration'    => 'required',
            'itinerary'   => 'required',
            'price'       => 'required|integer',
            'photo'       => 'nullable|image',
        ]);

        if ($request->photo) {
            $data['photo'] = $request->photo->store('tours');
        }

        TourPackage::create($data);

        return redirect()->route('tour-packages.index')->with('success', 'Tour package created.');
    }

    public function edit(TourPackage $tour_package)
    {
        return view('admin.tours.edit', ['tour' => $tour_package]);
    }

    public function update(Request $request, TourPackage $tour_package)
    {
        $data = $request->validate([
            'title'       => 'required',
            'description' => 'required',
            'duration'    => 'required',
            'itinerary'   => 'required',
            'price'       => 'required|integer',
            'photo'       => 'nullable|image',
        ]);

        if ($request->photo) {
            $data['photo'] = $request->photo->store('tours');
        }

        $tour_package->update($data);

        return redirect()->route('tour-packages.index')->with('success', 'Tour package updated.');
    }

    public function destroy(TourPackage $tour_package)
    {
        $tour_package->delete();

        return back()->with('success', 'Tour package deleted.');
    }
}
