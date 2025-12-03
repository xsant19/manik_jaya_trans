@extends('admin.layouts.admin')
@section('title', 'Add Tour Package')

@section('content')

<form method="POST" action="/admin/tour-packages" enctype="multipart/form-data"
      class="space-y-4 max-w-xl">
    @csrf

    <div>
        <label>Title</label>
        <input type="text" name="title" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Description</label>
        <textarea name="description" class="w-full border p-2 rounded"></textarea>
    </div>

    <div>
        <label>Duration</label>
        <select name="duration" class="w-full border p-2 rounded">
            <option value="half_day">Half Day</option>
            <option value="full_day">Full Day</option>
        </select>
    </div>

    <div>
        <label>Itinerary</label>
        <textarea name="itinerary" rows="5"
            class="w-full border p-2 rounded"></textarea>
    </div>

    <div>
        <label>Price</label>
        <input type="number" name="price" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Photo</label>
        <input type="file" name="photo" class="w-full">
    </div>

    <button class="px-6 py-2 bg-black text-white rounded">
        Save
    </button>

</form>

@endsection
