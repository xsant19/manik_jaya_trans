@extends('admin.layouts.admin')
@section('title', 'Add Airport Route')

@section('content')

<form method="POST" action="/admin/airport-transfers" class="space-y-4 max-w-xl">
    @csrf

    <div>
        <label>Route Name</label>
        <input type="text" name="route_name" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Price</label>
        <input type="number" name="price" class="w-full border p-2 rounded">
    </div>

    <button class="px-6 py-2 bg-black text-white rounded">
        Save
    </button>

</form>

@endsection
