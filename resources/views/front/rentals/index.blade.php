@extends('layouts.main')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-16">
    <h1 class="text-4xl font-bold mb-8">Daftar Mobil</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @foreach ($vehicles as $v)
        <a href="/{{ $locale }}/rentals/{{ $v->id }}"
           class="border rounded-lg overflow-hidden hover:shadow-xl">

            <img src="/storage/{{ $v->photo }}" class="h-48 w-full object-cover">

            <div class="p-4">
                <h3 class="text-xl font-semibold">{{ $v->name }}</h3>
                <p class="text-gray-600">{{ $v->capacity }} Seat</p>

                <p class="mt-3 font-bold">
                    Full Day: Rp {{ number_format($v->price_full_day) }}
                </p>
                <p class="font-bold">
                    Half Day: Rp {{ number_format($v->price_half_day) }}
                </p>
            </div>
        </a>
        @endforeach

    </div>
</div>

@endsection
