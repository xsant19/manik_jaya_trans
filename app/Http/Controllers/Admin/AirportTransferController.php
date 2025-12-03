<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AirportTransfer;
use Illuminate\Http\Request;

class AirportTransferController extends Controller
{
    public function index()
    {
        return view('admin.transfers.index', [
            'routes' => AirportTransfer::all()
        ]);
    }

    public function create()
    {
        return view('admin.transfers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'route_name' => 'required',
            'price'      => 'required|integer'
        ]);

        AirportTransfer::create($data);

        return redirect()->route('airport-transfers.index')->with('success', 'Route added.');
    }

    public function edit(AirportTransfer $airport_transfer)
    {
        return view('admin.transfers.edit', ['route' => $airport_transfer]);
    }

    public function update(Request $request, AirportTransfer $airport_transfer)
    {
        $data = $request->validate([
            'route_name' => 'required',
            'price'      => 'required|integer'
        ]);

        $airport_transfer->update($data);

        return redirect()->route('airport-transfers.index')->with('success', 'Route updated.');
    }

    public function destroy(AirportTransfer $airport_transfer)
    {
        $airport_transfer->delete();

        return back()->with('success', 'Route deleted.');
    }
}
