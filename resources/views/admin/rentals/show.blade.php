@extends('admin.layouts.admin')
@section('title', 'Rental Detail')

@section('content')

<div class="space-y-4 bg-white p-6 shadow rounded">

    <h2 class="text-2xl font-bold">{{ $booking->vehicle->name }}</h2>

    <p><strong>User:</strong> {{ $booking->user->name }}</p>
    <p><strong>Date:</strong> {{ $booking->date }}</p>
    <p><strong>Duration:</strong> {{ ucfirst($booking->duration_type) }}</p>
    <p><strong>Pickup:</strong> {{ $booking->pickup_location }}</p>

    <p><strong>Status:</strong> {{ $booking->booking_status }}</p>

    <form method="POST" action="/admin/rental-bookings/{{ $booking->id }}/status"
          class="mt-4 flex gap-2">
        @csrf @method('PUT')

        <select name="status" class="border p-2 rounded">
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="on_trip">On Trip</option>
            <option value="completed">Completed</option>
            <option value="canceled">Canceled</option>
        </select>

        <button class="px-4 py-2 bg-black text-white rounded">
            Update
        </button>
    </form>


    <hr class="my-6">

    <h3 class="text-xl font-semibold">Assign Driver</h3>

    <form method="POST" action="/admin/rental-bookings/{{ $booking->id }}/assign-driver"
          class="flex gap-2">
        @csrf @method('PUT')

        <select name="driver_id" class="border p-2 rounded">
            @foreach($drivers as $d)
            <option value="{{ $d->id }}">{{ $d->name }}</option>
            @endforeach
        </select>

        <button class="px-4 py-2 bg-black text-white rounded">
            Assign
        </button>

    </form>

</div>

@endsection
