@extends('admin.layouts.admin')
@section('title', 'Drivers')

@section('content')

<a href="/admin/drivers/create"
   class="px-4 py-2 bg-black text-white rounded">+ Add Driver</a>

<table class="w-full mt-6 bg-white shadow rounded">
    <thead class="border-b bg-gray-50">
        <tr class="text-left">
            <th class="p-3">Name</th>
            <th class="p-3">Phone</th>
            <th class="p-3">Status</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($drivers as $driver)
        <tr class="border-b">
            <td class="p-3">{{ $driver->name }}</td>
            <td class="p-3">{{ $driver->phone }}</td>
            <td class="p-3">{{ $driver->status }}</td>
            <td class="p-3 space-x-2">
                <a href="/admin/drivers/{{ $driver->id }}/edit"
                   class="px-3 py-1 bg-gray-700 text-white rounded">Edit</a>

                <form method="POST" action="/admin/drivers/{{ $driver->id }}" class="inline">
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
