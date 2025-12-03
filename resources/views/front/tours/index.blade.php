@extends('layouts.main')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-16">

    <h1 class="text-4xl font-bold mb-8">Paket Tour</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @foreach ($tours as $tour)
        <a href="/{{ $locale }}/tours/{{ $tour->id }}"
           class="border rounded-lg overflow-hidden hover:shadow-xl">

            <img src="/storage/{{ $tour->photo }}" class="h-48 w-full object-cover">

            <div class="p-4">
                <h3 class="text-xl font-semibold">{{ $tour->title }}</h3>

                <p class="mt-3 font-bold">
                    Rp {{ number_format($tour->price) }}
                </p>
            </div>
        </a>
        @endforeach

    </div>

</div>

@endsection
