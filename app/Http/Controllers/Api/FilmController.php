<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FilmController extends Controller
{
    // GET /api/films
    public function index(Request $request)
    {
        $query = Film::query();

        if ($request->has('status')) {
            $showing = $request->status === 'now_showing';
            $query->where('is_now_showing', $showing);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $films = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Daftar film',
            'data'    => $films,
        ]);
    }

    // GET /api/films/{id}
    public function show($id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json([
                'status'  => false,
                'message' => 'Film tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $film,
        ]);
    }

    // POST /api/admin/films  (admin only)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'          => 'required|string|max:200',
            'genre'          => 'required|string|max:100',
            'duration'       => 'required|string|max:50',
            'rating'         => 'required|in:SU,13+,17+,21+',
            'score'          => 'required|numeric|between:0,10',
            'synopsis'       => 'required|string',
            'poster_url'     => 'nullable|url',
            'is_now_showing' => 'required|boolean',
            'release_date'   => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $film = Film::create($request->all());

        return response()->json([
            'status'  => true,
            'message' => 'Film berhasil ditambahkan',
            'data'    => $film,
        ], 201);
    }

    // PUT /api/admin/films/{id}  (admin only)
    public function update(Request $request, $id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json([
                'status'  => false,
                'message' => 'Film tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'          => 'sometimes|string|max:200',
            'genre'          => 'sometimes|string|max:100',
            'duration'       => 'sometimes|string|max:50',
            'rating'         => 'sometimes|in:SU,13+,17+,21+',
            'score'          => 'sometimes|numeric|between:0,10',
            'synopsis'       => 'sometimes|string',
            'poster_url'     => 'sometimes|nullable|url',
            'is_now_showing' => 'sometimes|boolean',
            'release_date'   => 'sometimes|nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $film->update($request->all());

        return response()->json([
            'status'  => true,
            'message' => 'Film berhasil diperbarui',
            'data'    => $film,
        ]);
    }

    // DELETE /api/admin/films/{id}  (admin only)
    public function destroy($id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json([
                'status'  => false,
                'message' => 'Film tidak ditemukan',
            ], 404);
        }

        $film->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Film berhasil dihapus',
        ]);
    }
}
