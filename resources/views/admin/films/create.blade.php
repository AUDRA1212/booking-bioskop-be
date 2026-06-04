@extends('admin.layout')
@section('title', 'Tambah Film')
@section('page-title', 'Tambah Film')
@section('page-subtitle', 'Isi informasi film baru')

@section('content')
<div class="pt-6">
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Form -->
    <div class="lg:col-span-2">
        <div class="card p-6">
            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl text-red-300 text-sm space-y-1" style="background:#2d050522;border:1px solid #7f1d1d;">
                    @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.films.store') }}" id="filmForm">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="form-label">Judul Film *</label>
                        <input class="form-input" type="text" name="title" value="{{ old('title') }}" placeholder="contoh: Rangga & Cinta" required>
                    </div>
                    <div>
                        <label class="form-label">Genre *</label>
                        <input class="form-input" type="text" name="genre" value="{{ old('genre') }}" placeholder="Drama · Romance" required>
                    </div>
                    <div>
                        <label class="form-label">Durasi *</label>
                        <input class="form-input" type="text" name="duration" value="{{ old('duration') }}" placeholder="120 menit" required>
                    </div>
                    <div>
                        <label class="form-label">Rating Usia *</label>
                        <select class="form-input" name="rating" required>
                            <option value="">Pilih rating</option>
                            @foreach(['SU','13+','17+','21+'] as $r)
                                <option value="{{ $r }}" {{ old('rating')===$r?'selected':'' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Skor IMDb (0–10) *</label>
                        <input class="form-input" type="number" name="score" value="{{ old('score') }}" step="0.1" min="0" max="10" placeholder="8.5" required>
                    </div>
                    <div class="col-span-2">
                        <label class="form-label">URL Poster</label>
                        <input class="form-input" type="url" name="poster_url" id="posterUrlInput" value="{{ old('poster_url') }}" placeholder="https://image.tmdb.org/t/p/w500/...">
                        <p class="text-xs text-gray-600 mt-1">Gunakan URL dari TMDB atau sumber lainnya. Preview muncul di kanan.</p>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Rilis</label>
                        <input class="form-input" type="date" name="release_date" value="{{ old('release_date') }}">
                    </div>
                    <div>
                        <label class="form-label">Status Tayang *</label>
                        <select class="form-input" name="is_now_showing" required>
                            <option value="1" {{ old('is_now_showing')==='1'?'selected':'' }}>🟢 Sedang Tayang</option>
                            <option value="0" {{ old('is_now_showing')==='0'?'selected':'' }}>🟡 Segera Hadir</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="form-label">Sinopsis *</label>
                        <textarea class="form-input" name="synopsis" rows="5" placeholder="Cerita singkat tentang film..." required>{{ old('synopsis') }}</textarea>
                    </div>
                </div>
                <div class="flex gap-3 justify-end mt-6">
                    <a href="{{ route('admin.films.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Film
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview sidebar -->
    <div class="space-y-4">
        <div class="card p-5">
            <p class="text-sm font-semibold text-white mb-4">Preview Poster</p>
            <div id="posterPreview" class="w-full rounded-12 overflow-hidden mb-4" style="aspect-ratio:2/3;border-radius:12px;">
                <div class="poster-fallback poster-grad-1 w-full h-full" style="aspect-ratio:2/3;border-radius:12px;flex-direction:column;display:flex;align-items:center;justify-content:center;">
                    <svg class="w-12 h-12 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p class="text-gray-600 text-xs mt-2">Masukkan URL poster</p>
                </div>
            </div>
            <div class="space-y-2 text-xs text-gray-500">
                <p>💡 Tips:</p>
                <p>• Cari film di <strong class="text-gray-400">themoviedb.org</strong></p>
                <p>• Klik poster → Copy URL gambar</p>
                <p>• Atau gunakan link IMDB poster</p>
            </div>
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
        preview.innerHTML = `<img src="${url}" style="width:100%;height:100%;object-fit:cover;border-radius:12px;" onerror="this.parentElement.innerHTML='<div class=\\'poster-fallback poster-grad-2 w-full h-full\\'style=\\'border-radius:12px;flex-direction:column;display:flex;align-items:center;justify-content:center;\\'><p style=\\'color:#f87171;font-size:12px;\\'>URL tidak valid</p></div>'">`;
    }
});
</script>
@endpush
