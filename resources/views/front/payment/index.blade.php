@extends('layouts.main')

@section('content')
<div class="max-w-2xl mx-auto mt-20 p-6 bg-white shadow-lg rounded-lg">
    <h2 class="text-2xl font-bold mb-4">Payment</h2>

    <p class="mb-2">Booking ID: {{ $booking->id }}</p>
    <p class="mb-2 font-semibold">Total: Rp {{ number_format($booking->total_price) }}</p>

    <button id="pay-button"
        class="mt-4 w-full bg-black text-white py-3 rounded-lg hover:bg-gray-800">
        Bayar Sekarang (Midtrans)
    </button>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script type="text/javascript">
document.getElementById('pay-button').onclick = function () {
    snap.pay('{{ $snapToken }}');
};
</script>

@endsection
