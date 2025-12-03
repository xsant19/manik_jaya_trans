@extends('admin.layouts.admin')
@section('title', 'Rental Bookings')

@section('content')

<table class="w-full bg-white shadow rounded">
    <thead class="border-b bg-gray-50">
        <tr>
            <th class="p-3">User</th>
            <th class="p-3">Vehicle</th>
            <th class="p-3">Date</th>
            <th class="p-3">Status</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bookings as $b)
        <tr class="border-b">
            <td class="p-3">{{ $b->user->name }}</td>
            <td class="p-3">{{ $b->vehicle->name }}</td>
            <td class="p-3">{{ $b->date }}</td>
            <td class="p-3">{{ $b->booking_status }}</td>
            <td class="p-3">
                <a href="/admin/rental-bookings/{{ $b->id }}"
                   class="px-3 py-1 bg-black text-white rounded">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
