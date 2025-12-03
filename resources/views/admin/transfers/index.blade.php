@extends('admin.layouts.admin')
@section('title', 'Airport Transfer Routes')

@section('content')

<a href="/admin/airport-transfers/create"
   class="px-4 py-2 bg-black text-white rounded">+ Add Route</a>

<table class="w-full mt-6 bg-white shadow rounded">
    <thead class="border-b bg-gray-50">
        <tr class="text-left">
            <th class="p-3">Route</th>
            <th class="p-3">Price</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($routes as $r)
        <tr class="border-b">
            <td class="p-3">{{ $r->route_name }}</td>
            <td class="p-3">Rp {{ number_format($r->price) }}</td>
            <td class="p-3 space-x-2">
                <a href="/admin/airport-transfers/{{ $r->id }}/edit"
                    class="px-3 py-1 bg-gray-700 text-white rounded">Edit</a>

                <form method="POST"
                      action="/admin/airport-transfers/{{ $r->id }}"
                      class="inline">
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
