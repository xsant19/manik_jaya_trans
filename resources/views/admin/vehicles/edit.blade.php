@extends('admin.layouts.admin')
@section('title', 'Edit Vehicle')

@section('content')

<form method="POST"
      action="/admin/vehicles/{{ $vehicle->id }}"
      enctype="multipart/form-data"
      class="space-y-6 max-w-xl">

    @csrf
    @method('PUT')

    {{-- NAME --}}
    <div>
        <label class="block font-semibold mb-1">Name</label>
        <input type="text"
               name="name"
               value="{{ $vehicle->name }}"
               class="w-full border p-2 rounded">
    </div>

    {{-- TYPE --}}
    <div>
        <label class="block font-semibold mb-1">Type</label>
        <input type="text"
               name="type"
               value="{{ $vehicle->type }}"
               class="w-full border p-2 rounded">
    </div>

    {{-- CAPACITY --}}
    <div>
        <label class="block font-semibold mb-1">Capacity (seat)</label>
        <input type="number"
               name="capacity"
               value="{{ $vehicle->capacity }}"
               class="w-full border p-2 rounded">
    </div>

    {{-- PRICES --}}
    <div class="grid grid-cols-2 gap-4">

        <div>
            <label class="block font-semibold mb-1">Full Day Price</label>
            <input type="number"
                   name="price_full_day"
                   value="{{ $vehicle->price_full_day }}"
                   class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block font-semibold mb-1">Half Day Price</label>
            <input type="number"
                   name="price_half_day"
                   value="{{ $vehicle->price_half_day }}"
                   class="w-full border p-2 rounded">
        </div>

    </div>

    {{-- STATUS --}}
    <div>
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="available"
                {{ $vehicle->status == 'available' ? 'selected' : '' }}>
                Available
            </option>
            <option value="maintenance"
                {{ $vehicle->status == 'maintenance' ? 'selected' : '' }}>
                Maintenance
            </option>
        </select>
    </div>

    {{-- PHOTO --}}
    <div>
        <label class="block font-semibold mb-1">Photo</label>

        @if($vehicle->photo)
            <img src="/storage/{{ $vehicle->photo }}"
                 class="w-48 h-32 object-cover rounded shadow mb-3">
        @endif

        <input type="file" name="photo" class="w-full">
    </div>

    {{-- SUBMIT --}}
    <button class="px-6 py-2 bg-black text-white rounded hover:bg-gray-800">
        Update
    </button>

</form>

@endsection
