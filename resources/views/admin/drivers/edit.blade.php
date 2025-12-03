@extends('admin.layouts.admin')
@section('title', 'Edit Driver')

@section('content')

<form method="POST" action="/admin/drivers/{{ $driver->id }}" class="max-w-xl space-y-4">
    @csrf @method('PUT')

    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ $driver->name }}" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Phone</label>
        <input type="text" name="phone" value="{{ $driver->phone }}" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="available" {{ $driver->status=='available' ? 'selected' : '' }}>Available</option>
            <option value="on_trip" {{ $driver->status=='on_trip' ? 'selected' : '' }}>On Trip</option>
        </select>
    </div>

    <button class="px-6 py-2 bg-black text-white rounded">Update</button>

</form>

@endsection
