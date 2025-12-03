@extends('admin.layouts.admin')
@section('title', 'Airport Transfer Bookings')

@section('content')

<table class="w-full bg-white shadow rounded">
    <thead class="border-b bg-gray-50">
        <tr>
            <th class="p-3 text-left">User</th>
            <th class="p-3 text-left">Route</th>
            <th class="p-3 text-left">Date</th>
            <th class="p-3 text-left">Time</th>
            <th class="p-3 text-left">Total</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bookings as $b)
        <tr class="border-b">
            <td class="p-3">{{ $b->user->name }}</td>
            <td class="p-3">{{ $b->route->route_name }}</td>
            <td class="p-3">{{ $b->date }}</td>
            <td class="p-3">{{ $b->time }}</td>
            <td class="p-3">Rp {{ number_format($b->total_price) }}</td>
            <td class="p-3">{{ ucfirst($b->status) }}</td>
            <td class="p-3">
                <a href="/admin/transfer-bookings/{{ $b->id }}"
                   class="px-3 py-1 bg-black text-white rounded">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
