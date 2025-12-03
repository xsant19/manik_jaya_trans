@extends('admin.layouts.admin')
@section('title', 'Add Vehicle')

@section('content')

<form method="POST" action="/admin/vehicles" enctype="multipart/form-data"
      class="space-y-4 max-w-xl">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Type</label>
        <input type="text" name="type" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Capacity</label>
        <input type="number" name="capacity" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Full Day Price</label>
        <input type="number" name="price_full_day" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Half Day Price</label>
        <input type="number" name="price_half_day" class="w-full border p-2 rounded">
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
