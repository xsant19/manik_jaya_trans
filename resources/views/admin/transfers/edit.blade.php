@extends('admin.layouts.admin')
@section('title', 'Edit Airport Transfer Route')

@section('content')

<form method="POST"
      action="/admin/airport-transfers/{{ $route->id }}"
      class="space-y-4 max-w-xl">

    @csrf
    @method('PUT')

    <div>
        <label class="block font-semibold mb-1">Route Name</label>
        <input type="text"
               name="route_name"
               value="{{ $route->route_name }}"
               class="w-full border p-2 rounded">
    </div>

    <div>
        <label class="block font-semibold mb-1">Price</label>
        <input type="number"
               name="price"
               value="{{ $route->price }}"
               class="w-full border p-2 rounded">
    </div>

    <button class="px-6 py-2 bg-black te
