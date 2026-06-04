<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    // ═══════════════════ USER MANAGEMENT ═══════════════════

    // GET /api/admin/users
    public function listUsers()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return response()->json(['status' => true, 'data' => $users]);
    }

    // GET /api/admin/users/{id}
    public function showUser($id)
    {
        $user = User::with('bookings.film')->find($id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }
        return response()->json(['status' => true, 'data' => $user]);
    }

    // PUT /api/admin/users/{id}
    public function updateUser(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'  => 'sometimes|string|max:100',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'role'  => 'sometimes|in:user,admin',
            'phone' => 'sometimes|nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $user->update($request->only(['name', 'email', 'role', 'phone']));

        return response()->json([
            'status'  => true,
            'message' => 'User diperbarui',
            'data'    => $user,
        ]);
    }

    // POST /api/admin/users/{id}/ban
    public function banUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }
        if ($user->role === 'admin') {
            return response()->json(['status' => false, 'message' => 'Tidak bisa memblokir akun admin'], 403);
        }

        $user->update(['is_banned' => true]);
        $user->tokens()->delete(); // paksa logout

        return response()->json(['status' => true, 'message' => 'User berhasil diblokir', 'data' => $user]);
    }

    // POST /api/admin/users/{id}/unban
    public function unbanUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $user->update(['is_banned' => false]);

        return response()->json(['status' => true, 'message' => 'User berhasil dibuka blokirnya', 'data' => $user]);
    }

    // DELETE /api/admin/users/{id}
    public function deleteUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        if ($user->role === 'admin') {
            return response()->json(['status' => false, 'message' => 'Tidak bisa hapus akun admin'], 403);
        }

        $user->delete();
        return response()->json(['status' => true, 'message' => 'User dihapus']);
    }

    // ═══════════════════ BOOKING MANAGEMENT ═══════════════════

    // GET /api/admin/bookings
    public function listBookings(Request $request)
    {
        $query = Booking::with(['user', 'film'])->orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('film_id')) {
            $query->where('film_id', $request->film_id);
        }

        $bookings = $query->get();

        return response()->json(['status' => true, 'data' => $bookings]);
    }

    // PUT /api/admin/bookings/{id}/status
    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $booking->update(['status' => $request->status]);

        return response()->json([
            'status'  => true,
            'message' => 'Status booking diperbarui',
            'data'    => $booking,
        ]);
    }

    // ═══════════════════ DASHBOARD STATS ═══════════════════

    // GET /api/admin/stats
    public function stats()
    {
        return response()->json([
            'status' => true,
            'data'   => [
                'total_films'    => Film::count(),
                'now_showing'    => Film::where('is_now_showing', true)->count(),
                'coming_soon'    => Film::where('is_now_showing', false)->count(),
                'total_users'    => User::where('role', 'user')->count(),
                'total_bookings' => Booking::count(),
                'total_revenue'  => Booking::where('status', 'paid')->sum('total_price'),
                'recent_bookings' => Booking::with(['user', 'film'])
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get(),
            ],
        ]);
    }
}
