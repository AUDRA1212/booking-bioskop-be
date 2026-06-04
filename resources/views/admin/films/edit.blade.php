@extends('admin.layout')
@section('title', 'Edit Film')
@section('page-title', 'Edit Film')
@section('page-subtitle', $film->title)

@section('content')
<div class="pt-6">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">
        <div class="card p-6">
            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl text-red-300 text-sm space-y-1" style="background:#2d050522;border:1px solid #7f1d1d;">
                    @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.films.update', $film->id) }}">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="form-label">Judul Film *</label>
                        <input class="form-input" type="text" name="title" value="{{ old('title', $film->title) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Genre *</label>
                        <input class="form-input" type="text" name="genre" value="{{ old('genre', $film->genre) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Durasi *</label>
                        <input class="form-input" type="text" name="duration" value="{{ old('duration', $film->duration) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Rating Usia *</label>
                        <select class="form-input" name="rating" required>
                            @foreach(['SU','13+','17+','21+'] as $r)
                                <option value="{{ $r }}" {{ old('rating', $film->rating)===$r?'selected':'' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Skor IMDb (0–10) *</label>
                        <input class="form-input" type="number" name="score" value="{{ old('score', $film->score) }}" step="0.1" min="0" max="10" required>
                    </div>
                    <div class="col-span-2">
                        <label class="form-label">URL Poster</label>
                        <input class="form-input" type="text" name="poster_url" id="posterUrlInput" value="{{ old('poster_url', $film->getRawOriginal('poster_url')) }}" placeholder="https://... atau /posters/nama.png">
                    </div>
                    <div>
                        <label class="form-label">Tanggal Rilis</label>
                        <input class="form-input" type="date" name="release_date" value="{{ old('release_date', $film->release_date?->format('Y-m-d')) }}">
                    </div>
                    <div>
                        <label class="form-label">Status Tayang *</label>
                        <select class="form-input" name="is_now_showing" required>
                            <option value="1" {{ old('is_now_showing', $film->is_now_showing) ? 'selected' : '' }}>🟢 Sedang Tayang</option>
                            <option value="0" {{ !old('is_now_showing', $film->is_now_showing) ? 'selected' : '' }}>🟡 Segera Hadir</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="form-label">Sinopsis *</label>
                        <textarea class="form-input" name="synopsis" rows="5" required>{{ old('synopsis', $film->synopsis) }}</textarea>
                    </div>
                </div>
                <div class="flex gap-3 justify-end mt-6">
                    <a href="{{ route('admin.films.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Perbarui Film
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview sidebar -->
    <div class="space-y-4">
        <div class="card p-5">
            <p class="text-sm font-semibold text-white mb-4">Preview Poster</p>
            <div id="posterPreview" class="w-full overflow-hidden mb-4" style="aspect-ratio:2/3;border-radius:12px;">
                @if($film->getRawOriginal('poster_url'))
                    <img id="posterImg" src="{{ $film->poster_url }}" style="width:100%;height:100%;object-fit:cover;border-radius:12px;"
                         onerror="this.style.display='none'">
                @else
                    <div class="poster-fallback poster-grad-1 w-full h-full" style="border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <span style="font-size:48px;font-weight:900;color:rgba(255,255,255,0.4);">{{ strtoupper(substr($film->title,0,1)) }}</span>
                    </div>
                @endif
            </div>
            <!-- Film info card -->
            <div class="space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Status</span>
                    @if($film->is_now_showing) <span class="badge badge-green">Tayang</span>
                    @else <span class="badge badge-yellow">Segera</span>
                    @endif
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Dibuat</span>
                    <span class="text-gray-300">{{ $film->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-500">Total booking</span>
                    <span class="text-gray-300">{{ $film->bookings()->count() }} tiket</span>
                </div>
            </div>
        </div>

        <!-- Danger zone -->
        <div class="card p-5" style="border-color:#7f1d1d22;">
            <p class="text-sm font-semibold text-red-400 mb-3">Zona Berbahaya</p>
            <p class="text-xs text-gray-500 mb-3">Menghapus film akan menghapus semua data terkait secara permanen.</p>
            <button onclick="confirmAction('Hapus film &quot;{{ addslashes($film->title) }}&quot; secara permanen?', () => document.getElementById(\'delForm\').submit(), \'Hapus Film\')" class="btn btn-danger w-full justify-center">
                Hapus Film Ini
            </button>
            <form id="delForm" method="POST" action="{{ route('admin.films.destroy', $film->id) }}" class="hidden">@csrf @method('DELETE')</form>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('posterUrlInput').addEventListener('input', function() {
    const url = this.value.trim();
    const preview = document.getElementById('posterPreview');
    if (url) {
        preview.innerHTML = `<img src="${url}" style="width:100%;height:100%;object-fit:cover;border-radius:12px;" onerror="this.parentElement.innerHTML='<div style=\\'width:100%;height:100%;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#2d0505;\\'><p style=\\'color:#f87171;font-size:12px;\\'>URL tidak valid</p></div>'">`;
    }
});
</script>
@endpush
