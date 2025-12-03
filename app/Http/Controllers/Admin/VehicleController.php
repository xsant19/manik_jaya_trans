<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        return view('admin.vehicles.index', [
            'vehicles' => Vehicle::all()
        ]);
    }

    public function create()
    {
        return view('admin.vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required',
            'type'           => 'required',
            'capacity'       => 'required|integer',
            'price_full_day' => 'required|integer',
            'price_half_day' => 'required|integer',
            'photo'          => 'nullable|image'
        ]);

        if ($request->photo) {
            $data['photo'] = $request->photo->store('vehicles');
        }

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle created.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'name'           => 'required',
            'type'           => 'required',
            'capacity'       => 'required|integer',
            'price_full_day' => 'required|integer',
            'price_half_day' => 'required|integer',
            'photo'          => 'nullable|image'
        ]);

        if ($request->photo) {
            $data['photo'] = $request->photo->store('vehicles');
        }

        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return back()->with('success', 'Vehicle deleted.');
    }
}
