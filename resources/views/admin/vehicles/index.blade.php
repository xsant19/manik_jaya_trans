@extends('admin.layouts.admin')
@section('title', 'Vehicles')

@section('content')

<a href="/admin/vehicles/create"
   class="px-4 py-2 bg-black text-white rounded">+ Add Vehicle</a>

<table class="w-full mt-6 bg-white shadow rounded">
    <thead class="border-b">
        <tr class="text-left">
            <th class="p-3">Name</th>
            <th class="p-3">Type</th>
            <th class="p-3">Price</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($vehicles as $v)
        <tr class="border-b">
            <td class="p-3">{{ $v->name }}</td>
            <td class="p-3">{{ $v->type }}</td>
            <td class="p-3">
                FD: Rp {{ number_format($v->price_full_day) }} <br>
                HD: Rp {{ number_format($v->price_half_day) }}
            </td>
            <td class="p-3 space-x-2">
                <a href="/admin/vehicles/{{ $v->id }}/edit"
                   class="px-3 py-1 bg-gray-700 text-white rounded">Edit</a>

                <form method="POST" action="/admin/vehicles/{{ $v->id }}" class="inline">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1 bg-red-600 text-white rounded">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
