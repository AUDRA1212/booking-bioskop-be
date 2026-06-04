<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized  = env('MIDTRANS_IS_SANITIZED', true);
        Config::$is3ds        = env('MIDTRANS_IS_3DS', true);
        Config::$curlOptions  = [CURLOPT_SSL_VERIFYPEER => false]; // ← TAMBAH INI
    }

    public function charge(Request $request)
    {
        $request->validate([
            'film_id'   => 'required|exists:films,id',
            'show_date' => 'required|date',
            'show_time' => 'required|string',
            'seats'     => 'required|array|min:1',
            'seats.*'   => 'string',
        ]);

        $film         = Film::findOrFail($request->film_id);
        $pricePerSeat = 35000;
        $totalSeats   = count($request->seats);
        $totalPrice   = $pricePerSeat * $totalSeats;
        $bookingCode  = 'TKT-' . strtoupper(Str::random(8));
        $user         = $request->user();

        $booking = Booking::create([
            'user_id'        => $user->id,
            'film_id'        => $request->film_id,
            'booking_code'   => $bookingCode,
            'show_date'      => $request->show_date,
            'show_time'      => $request->show_time,
            'seats'          => $request->seats,
            'total_seats'    => $totalSeats,
            'total_price'    => $totalPrice,
            'status'         => 'pending',
            'payment_method' => 'midtrans',
        ]);

        $params = [
            'transaction_details' => [
                'order_id'     => $bookingCode,
                'gross_amount' => (int) $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
            ],
            'item_details' => [[
                'id'       => 'FILM-' . $film->id,
                'price'    => $pricePerSeat,
                'quantity' => $totalSeats,
                'name'     => 'Tiket ' . $film->title,
            ]],
        ];

        try {
            // Suppress PHP notices/warnings dari Midtrans library (kompatibilitas PHP 8.x)
            set_error_handler(function ($errno, $errstr) {
                return true; // abaikan warning
            });

            $snapToken = Snap::getSnapToken($params);

            restore_error_handler();

            return response()->json([
                'status'       => true,
                'snap_token'   => $snapToken,
                'booking_id'   => $booking->id,
                'booking_code' => $bookingCode,
            ]);
        } catch (\Exception $e) {
            restore_error_handler();
            $booking->delete();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function notification(Request $request)
    {
        $notif       = new Notification();
        $orderId     = $notif->order_id;
        $statusCode  = $notif->status_code;
        $grossAmount = $notif->gross_amount;
        $signKey     = $notif->signature_key;

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . env('MIDTRANS_SERVER_KEY'));
        if ($signKey !== $expected) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $booking = Booking::where('booking_code', $orderId)->first();
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $txStatus    = $notif->transaction_status;
        $fraudStatus = $notif->fraud_status;

        if ($txStatus == 'capture') {
            $booking->status = ($fraudStatus == 'challenge') ? 'pending' : 'paid';
        } elseif ($txStatus == 'settlement') {
            $booking->status = 'paid';
        } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'])) {
            $booking->status = 'cancelled';
        } elseif ($txStatus == 'pending') {
            $booking->status = 'pending';
        }

        $booking->save();
        return response()->json(['message' => 'OK']);
    }

    public function confirm(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'status'  => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        $booking->status = 'paid';
        $booking->save();

        return response()->json([
            'status'  => true,
            'message' => 'Pembayaran dikonfirmasi',
        ]);
    }

    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'status'  => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        $booking->status = 'cancelled';
        $booking->save();

        return response()->json([
            'status'  => true,
            'message' => 'Transaksi dibatalkan',
        ]);
    }
}