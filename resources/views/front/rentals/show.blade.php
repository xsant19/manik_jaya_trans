@extends('layouts.main')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <img src="/storage/{{ $vehicle->photo }}" class="rounded-lg shadow">

        <div>
            <h1 class="text-3xl font-bold">{{ $vehicle->name }}</h1>

            <p class="mt-4">
                <strong>Capacity:</strong> {{ $vehicle->capacity }} seat
            </p>

            <form class="mt-6 space-y-4" method="POST" action="/{{ $locale }}/rentals/book">
                @csrf

                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                <div>
                    <label>Tanggal</label>
                    <input type="date" name="date" required
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <label>Jam Mulai</label>
                    <input type="time" name="start_time" required
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <label>Durasi</label>
                    <select name="duration_type" class="w-full border p-2 rounded">
                        <option value="full_day">Full Day (10 Jam)</option>
                        <option value="half_day">Half Day (6 Jam)</option>
                    </select>
                </div>

                <div>
                    <label>Lokasi Jemput</label>
                    <input type="text" name="pickup_location" class="w-full border p-2 rounded">
                </div>

                <button class="w-full bg-black text-white py-3 rounded-lg">
                    Booking Sekarang
                </button>

            </form>
        </div>

    </div>
</div>

@endsection
