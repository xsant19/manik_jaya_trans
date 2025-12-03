@extends('layouts.main')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-16">

    <img src="/storage/{{ $tour->photo }}" class="w-full rounded-lg shadow">

    <h1 class="text-3xl font-bold mt-6">{{ $tour->title }}</h1>

    <p class="mt-4">{{ $tour->description }}</p>

    <h3 class="text-xl font-bold mt-6">Itinerary:</h3>
    <pre class="bg-gray-100 p-4 rounded mt-2 whitespace-pre-wrap">
{{ $tour->itinerary }}
    </pre>

    <form method="POST" action="/{{ $locale }}/tours/book" class="mt-6 space-y-4">
        @csrf

        <input type="hidden" name="package_id" value="{{ $tour->id }}">

        <div>
            <label>Tanggal</label>
            <input type="date" name="date" class="w-full border p-2 rounded">
        </div>

        <button class="w-full bg-black text-white py-3 rounded-lg">
            Book Tour Sekarang
        </button>

    </form>

</div>

@endsection
