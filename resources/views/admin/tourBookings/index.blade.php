@extends('admin.layouts.admin')
@section('title', 'Tour Bookings')

@section('content')

<table class="w-full bg-white shadow rounded">
    <thead class="border-b bg-gray-50">
        <tr>
            <th class="p-3 text-left">User</th>
            <th class="p-3 text-left">Package</th>
            <th class="p-3 text-left">Date</th>
            <th class="p-3 text-left">Total</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bookings as $b)
        <tr class="border-b">
            <td class="p-3">{{ $b->user->name }}</td>
            <td class="p-3">{{ $b->package->title }}</td>
            <td class="p-3">{{ $b->date }}</td>
            <td class="p-3">Rp {{ number_format($b->total_price) }}</td>
            <td class="p-3">{{ ucfirst($b->status) }}</td>
            <td class="p-3">
                <a href="/admin/tour-bookings/{{ $b->id }}"
                   class="px-3 py-1 bg-black text-white rounded">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
