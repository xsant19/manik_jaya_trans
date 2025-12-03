@extends('admin.layouts.admin')
@section('title', 'Tour Packages')

@section('content')

<a href="/admin/tour-packages/create"
   class="px-4 py-2 bg-black text-white rounded">+ Add Tour Package</a>

<table class="w-full mt-6 bg-white shadow rounded">
    <thead class="border-b bg-gray-50">
        <tr class="text-left">
            <th class="p-3">Title</th>
            <th class="p-3">Duration</th>
            <th class="p-3">Price</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($tours as $tour)
        <tr class="border-b">
            <td class="p-3">{{ $tour->title }}</td>
            <td class="p-3">{{ ucfirst($tour->duration) }}</td>
            <td class="p-3">Rp {{ number_format($tour->price) }}</td>
            <td class="p-3 space-x-2">
                <a href="/admin/tour-packages/{{ $tour->id }}/edit"
                    class="px-3 py-1 bg-gray-700 text-white rounded">Edit</a>

                <form method="POST"
                      action="/admin/tour-packages/{{ $tour->id }}"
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
