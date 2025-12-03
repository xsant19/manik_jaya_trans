@extends('admin.layouts.admin')
@section('title', 'Edit Tour Package')

@section('content')

<form method="POST"
      action="/admin/tour-packages/{{ $tour->id }}"
      enctype="multipart/form-data"
      class="space-y-4 max-w-xl">

    @csrf
    @method('PUT')

    <div>
        <label class="block font-semibold mb-1">Title</label>
        <input type="text"
               name="title"
               value="{{ $tour->title }}"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Description</label>
        <textarea name="description"
                  class="w-full border p-2 rounded"
                  rows="3">{{ $tour->description }}</textarea>
    </div>

    <div>
        <label class="block font-semibold mb-1">Duration</label>
        <select name="duration" class="w-full border p-2 rounded">
            <option value="half_day"
                {{ $tour->duration=='half_day' ? 'selected' : '' }}>
                Half Day
            </option>

            <option value="full_day"
                {{ $tour->duration=='full_day' ? 'selected' : '' }}>
                Full Day
            </option>
        </select>
    </div>

    <div>
        <label class="block font-semibold mb-1">Itinerary</label>
        <textarea name="itinerary"
                  rows="6"
                  class="w-full border p-2 rounded">{{ $tour->itinerary }}</textarea>
    </div>

    <div>
        <label class="block font-semibold mb-1">Price</label>
        <input type="number"
               name="price"
               value="{{ $tour->price }}"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Photo</label>

        @if($tour->photo)
            <img src="/storage/{{ $tour->photo }}"
                 class="w-48 rounded mb-3 shadow">
        @endif

        <input type="file" name="photo" class="w-full">
    </div>

    <button class="px-6 py-2 bg-black text-white rounded">
        Update
    </button>

</form>

@endsection
