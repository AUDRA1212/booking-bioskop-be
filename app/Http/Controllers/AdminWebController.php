<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminWebController extends Controller
{
    // ══════════════════════════════════════════════
    //  AUTH
    // ══════════════════════════════════════════════

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun ini bukan admin.']);
            }
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ══════════════════════════════════════════════
    //  DASHBOARD
    // ══════════════════════════════════════════════

    public function dashboard()
    {
        $stats = [
            'total_films'    => Film::count(),
            'now_showing'    => Film::where('is_now_showing', true)->count(),
            'coming_soon'    => Film::where('is_now_showing', false)->count(),
            'total_users'    => User::where('role', 'user')->count(),
            'banned_users'   => User::where('is_banned', true)->count(),
            'total_bookings' => Booking::count(),
            'total_revenue'  => Booking::where('status', 'paid')->sum('total_price'),
        ];
        $recent_bookings = Booking::with(['user', 'film'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Chart data: last 7 days
        $chartLabels = [];
        $chartBookings = [];
        $chartRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[]  = $date->format('d M');
            $chartBookings[] = Booking::whereDate('created_at', $date)->count();
            $chartRevenue[]  = (int) Booking::whereDate('created_at', $date)->where('status', 'paid')->sum('total_price');
        }

        $topFilms = Film::withCount('bookings')->orderByDesc('bookings_count')->limit(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'recent_bookings', 'chartLabels', 'chartBookings', 'chartRevenue', 'topFilms'
        ));
    }

    // ══════════════════════════════════════════════
    //  FILM CRUD
    // ══════════════════════════════════════════════

    public function filmIndex()
    {
        $films = Film::orderBy('created_at', 'desc')->get();
        return view('admin.films.index', compact('films'));
    }

    public function filmCreate()
    {
        return view('admin.films.create');
    }

    public function filmStore(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:200',
            'genre'          => 'required|string|max:100',
            'duration'       => 'required|string|max:50',
            'rating'         => 'required|in:SU,13+,17+,21+',
            'score'          => 'required|numeric|between:0,10',
            'synopsis'       => 'required|string',
            'poster_url'     => 'nullable|string|max:500',
            'is_now_showing' => 'required|boolean',
            'release_date'   => 'nullable|date',
        ]);

        Film::create($request->all());
        return redirect()->route('admin.films.index')->with('success', 'Film berhasil ditambahkan!');
    }

    public function filmEdit($id)
    {
        $film = Film::findOrFail($id);
        return view('admin.films.edit', compact('film'));
    }

    public function filmUpdate(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        $request->validate([
            'title'          => 'required|string|max:200',
            'genre'          => 'required|string|max:100',
            'duration'       => 'required|string|max:50',
            'rating'         => 'required|in:SU,13+,17+,21+',
            'score'          => 'required|numeric|between:0,10',
            'synopsis'       => 'required|string',
            'poster_url'     => 'nullable|string|max:500',
            'is_now_showing' => 'required|boolean',
            'release_date'   => 'nullable|date',
        ]);

        $data = $request->all();
        // Jika poster_url adalah full URL dari server lokal sendiri, kembalikan ke path relatif
        if (isset($data['poster_url'])) {
            $data['poster_url'] = preg_replace('#^https?://[^/]+(/posters/.+)$#', '$1', $data['poster_url']);
        }
        $film->update($data);
        return redirect()->route('admin.films.index')->with('success', 'Film berhasil diperbarui!');
    }

    public function filmDestroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();
        return redirect()->route('admin.films.index')->with('success', 'Film berhasil dihapus!');
    }

    public function filmToggle($id)
    {
        $film = Film::findOrFail($id);
        $film->update(['is_now_showing' => !$film->is_now_showing]);
        $status = $film->is_now_showing ? 'Sedang Tayang' : 'Segera Hadir';
        return back()->with('success', "{$film->title} diubah ke: {$status}");
    }

    // ══════════════════════════════════════════════
    //  USER MANAGEMENT
    // ══════════════════════════════════════════════

    public function userIndex()
    {
        $users = User::where('role', 'user')
            ->withCount('bookings')
            ->withSum(['bookings' => fn($q) => $q->where('status', 'paid')], 'total_price')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.users.index', compact('users'));
    }

    public function userBan(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak bisa memblokir akun admin.');
        }
        $user->update(['is_banned' => true]);
        $user->tokens()->delete();
        return back()->with('success', "User {$user->name} berhasil diblokir.");
    }

    public function userUnban($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_banned' => false]);
        return back()->with('success', "User {$user->name} berhasil dibuka blokirnya.");
    }

    public function userDelete($id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak bisa menghapus akun admin.');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}
