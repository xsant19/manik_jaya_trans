@extends('layouts.main')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-16">

    <h1 class="text-4xl font-bold mb-8">Airport Transfer</h1>

    <form method="POST" action="/{{ $locale }}/transfers/book" class="space-y-4">
        @csrf

        <div>
            <label>Pilih Rute</label>
            <select name="transfer_id" class="w-full border p-2 rounded">
                @foreach ($routes as $r)
                <option value="{{ $r->id }}">
                    {{ $r->route_name }} - Rp {{ number_format($r->price) }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Tanggal</label>
            <input type="date" name="date" class="w-full border p-2 rounded">
        </div>

        <div>
            <label>Jam</label>
            <input type="time" name="time" class="w-full border p-2 rounded">
        </div>

        <div>
            <label>Lokasi Jemput</label>
            <input type="text" name="pickup_location" class="w-full border p-2 rounded">
        </div>

        <button class="w-full bg-black text-white py-3 rounded-lg">
            Booking Transfer
        </button>

    </form>

</div>

@endsection
