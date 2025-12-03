@extends('layouts.main')

@section('content')

<!-- HERO -->
<section class="relative h-[500px] bg-cover bg-center"
    style="background-image: url('/images/hero.jpg')">
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative z-10 flex flex-col justify-center items-center h-full text-white text-center px-6">
        <h1 class="text-5xl font-bold">Manik Jaya Trans</h1>
        <p class="text-xl mt-4">Rental Mobil • Paket Tour • Airport Transfer</p>
    </div>
</section>

<!-- SERVICES -->
<section class="py-16 px-6 max-w-6xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="/{{ $locale }}/rentals"
           class="border p-8 rounded-lg hover:shadow-xl transition">
            <h3 class="text-2xl font-semibold mb-2">Rental Mobil</h3>
            <p class="text-gray-600">Full Day & Half Day dengan Supir</p>
        </a>

        <a href="/{{ $locale }}/tours"
           class="border p-8 rounded-lg hover:shadow-xl transition">
            <h3 class="text-2xl font-semibold mb-2">Paket Tour</h3>
            <p class="text-gray-600">Destinasi wisata pilihan dengan itinerary lengkap</p>
        </a>

        <a href="/{{ $locale }}/transfers"
           class="border p-8 rounded-lg hover:shadow-xl transition">
            <h3 class="text-2xl font-semibold mb-2">Airport Transfer</h3>
            <p class="text-gray-600">Jemputan Bandara & Hotel Shuttle</p>
        </a>

    </div>
</section>

@endsection
