@extends('admin.layouts.admin')
@section('title', 'Add Driver')

@section('content')

<form method="POST" action="/admin/drivers" class="max-w-xl space-y-4">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name" class="w-full border p-2 rounded">
    </div>

    <div>
        <label>Phone</label>
        <input type="text" name="phone" class="w-full border p-2 rounded">
    </div>

    <button class="px-6 py-2 bg-black text-white rounded">Save</button>

</form>

@endsection
