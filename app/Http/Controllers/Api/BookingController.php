<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // GET /api/bookings  (booking milik user yg login)
    public function index(Request $request)
    {
        $bookings = Booking::with(['film'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $bookings,
        ]);
    }

    // GET /api/bookings/{id}
    public function show(Request $request, $id)
    {
        $booking = Booking::with(['film', 'user'])
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'status'  => false,
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $booking,
        ]);
    }

    // POST /api/bookings
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'film_id'        => 'required|exists:films,id',
            'show_date'      => 'required|date',
            'show_time'      => 'required|string',
            'seats'          => 'required|array|min:1',
            'seats.*'        => 'string',
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $film = Film::findOrFail($request->film_id);

        $pricePerSeat = 35000;
        $totalSeats   = count($request->seats);
        $totalPrice   = $pricePerSeat * $totalSeats;

        $booking = Booking::create([
            'user_id'        => $request->user()->id,
            'film_id'        => $request->film_id,
            'booking_code'   => 'TKT-' . strtoupper(Str::random(8)),
            'show_date'      => $request->show_date,
            'show_time'      => $request->show_time,
            'seats'          => $request->seats,
            'total_seats'    => $totalSeats,
            'total_price'    => $totalPrice,
            'status'         => 'paid',
            'payment_method' => $request->payment_method,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Tiket berhasil dipesan',
            'data'    => $booking->load('film'),
        ], 201);
    }

    // GET /api/bookings/code/{code}  (cek tiket by code)
    public function checkByCode(Request $request, $code)
    {
        $booking = Booking::with(['film', 'user'])
            ->where('booking_code', $code)
            ->first();

        if (!$booking) {
            return response()->json([
                'status'  => false,
                'message' => 'Kode tiket tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $booking,
        ]);
    }
}
