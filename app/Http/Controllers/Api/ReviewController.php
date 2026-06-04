<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Film;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // GET /api/films/{id}/reviews
    public function index($filmId)
    {
        $reviews = Review::with('user')
            ->where('film_id', $filmId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($r) {
                return [
                    'id'         => $r->id,
                    'rating'     => $r->rating,
                    'comment'    => $r->comment,
                    'user_name'  => $r->user->name ?? 'Anonim',
                    'created_at' => $r->created_at->diffForHumans(),
                ];
            });

        $avgRating = Review::where('film_id', $filmId)->avg('rating');

        return response()->json([
            'status'     => true,
            'avg_rating' => round($avgRating, 1),
            'total'      => $reviews->count(),
            'data'       => $reviews,
        ]);
    }

    // POST /api/films/{id}/reviews
    public function store(Request $request, $filmId)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Film::findOrFail($filmId);

        $review = Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'film_id' => $filmId],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return response()->json([
            'status'  => true,
            'message' => 'Review berhasil disimpan!',
            'data'    => $review,
        ], 201);
    }

    // GET /api/films/{id}/my-review
    public function myReview(Request $request, $filmId)
    {
        $review = Review::where('user_id', $request->user()->id)
            ->where('film_id', $filmId)
            ->first();

        return response()->json([
            'status' => true,
            'data'   => $review,
        ]);
    }
}
