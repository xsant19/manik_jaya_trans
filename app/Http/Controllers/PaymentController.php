<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RentalBooking;
use App\Models\TourBooking;
use App\Models\TransferBooking;
use App\Services\MidtransService;

class PaymentController extends Controller
{
    public function pay($locale, $id)
    {
        // app()->setLocale($locale);

        // Find booking in 3 tables
        $booking = RentalBooking::find($id)
                ?? TourBooking::find($id)
                ?? TransferBooking::find($id);

        if (!$booking) {
            abort(404);
        }

        $midtrans = new MidtransService();
        $snapToken = $midtrans->getSnapToken($booking);

        return view('front.payment.index', [
            'booking' => $booking,
            'snapToken' => $snapToken,
            'locale' => $locale
        ]);
    }


    // MIDTRANS CALLBACK
    public function callback(Request $request)
    {
        $orderId     = $request->order_id;
        $status      = $request->transaction_status;
        $fraudStatus = $request->fraud_status;

        // cek di semua type booking
        $booking = RentalBooking::find($orderId)
                ?? TourBooking::find($orderId)
                ?? TransferBooking::find($orderId);

        if (!$booking) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($status == 'capture' || $status == 'settlement') {
            $booking->payment_status = 'paid';
            $booking->status = 'paid';
        } elseif ($status == 'pending') {
            $booking->payment_status = 'pending';
        } elseif ($status == 'deny' || $status == 'cancel') {
            $booking->payment_status = 'pending';
        }

        $booking->save();

        return response()->json(['status' => 'OK']);
    }
}
