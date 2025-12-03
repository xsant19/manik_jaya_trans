@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-gray-600">Rental Bookings</h3>
        <p class="text-3xl font-bold">{{ $totalRentals }}</p>
    </div>

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-gray-600">Tour Bookings</h3>
        <p class="text-3xl font-bold">{{ $totalTours }}</p>
    </div>

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-gray-600">Transfer Bookings</h3>
        <p class="text-3xl font-bold">{{ $totalTransfers }}</p>
    </div>

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-gray-600">Income</h3>
        <p class="text-3xl font-bold">Rp {{ number_format($income) }}</p>
    </div>

</div>

@endsection
