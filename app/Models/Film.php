<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'genre',
        'duration',
        'rating',
        'score',
        'synopsis',
        'poster_url',
        'is_now_showing',
        'release_date',
    ];

    protected function casts(): array
    {
        return [
            'is_now_showing' => 'boolean',
            'score' => 'float',
            'release_date' => 'date',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // API response: poster_url jadi full URL sesuai domain (lokal atau ngrok)
    public function getPosterUrlAttribute($value): ?string
    {
        if (!$value) return null;
        if (str_starts_with($value, 'http')) return $value;
        return url($value);
    }

    // Simpan nilai asli (path relatif) ke DB
    public function getRawPosterPath(): ?string
    {
        return $this->getRawOriginal('poster_url');
    }
}
