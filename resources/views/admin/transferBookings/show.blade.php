@extends('admin.layouts.admin')
@section('title', 'Transfer Booking Detail')

@section('content')

<div class="bg-white p-6 rounded shadow space-y-4">

    <h2 class="text-2xl font-bold">Airport Transfer</h2>

    <p><strong>User:</strong> {{ $booking->user->name }}</p>
    <p><strong>Route:</strong> {{ $booking->route->route_name }}</p>
    <p><strong>Date:</strong> {{ $booking->date }}</p>
    <p><strong>Time:</strong> {{ $booking->time }}</p>
    <p><strong>Pickup:</strong> {{ $booking->pickup_location }}</p>
    <p><strong>Total Price:</strong> Rp {{ number_format($booking->total_price) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>

    <hr class="my-6">

    <h3 class="text-xl font-semibold mb-2">Update Status</h3>

    <form method="POST" action="/admin/transfer-bookings/{{ $booking->id }}/status"
          class="flex gap-3">
        @csrf
        @method('PUT')

        <select name="status" class="border p-2 rounded">
            <option value="pending"   {{ $booking->status=='pending'?'selected':'' }}>Pending</option>
            <option value="paid"      {{ $booking->status=='paid'?'selected':'' }}>Paid</option>
            <option value="completed" {{ $booking->status=='completed'?'selected':'' }}>Completed</option>
            <option value="canceled"  {{ $booking->status=='canceled'?'selected':'' }}>Canceled</option>
        </select>

        <button class="px-5 py-2 bg-black text-white rounded">
            Update
        </button>
    </form>

</div>

@endsection
