@extends('admin.layout')
@section('title', 'Kelola Film')
@section('page-title', 'Kelola Film')
@section('page-subtitle', $films->count().' film terdaftar dalam sistem')

@section('content')
<div class="pt-6 space-y-4">

<!-- ── Toolbar ── -->
<div class="flex flex-wrap items-center gap-3">
    <!-- Search -->
    <div class="search-wrap flex-1 min-w-48 max-w-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input id="searchFilm" class="form-input" placeholder="Cari judul film...">
    </div>
    <!-- Filter tabs -->
    <div id="filmFilterTabs" class="flex items-center gap-1 p-1 rounded-xl" style="background:#0f0f1e;border:1px solid #1e1e30;">
        <button class="filter-tab active" data-filter="all">Semua</button>
        <button class="filter-tab" data-filter="tayang">Tayang</button>
        <button class="filter-tab" data-filter="segera">Segera</button>
    </div>
    <!-- View toggle -->
    <div class="flex gap-1 p-1 rounded-xl" style="background:#0f0f1e;border:1px solid #1e1e30;">
        <button id="viewGrid" onclick="setView('grid')" class="filter-tab active" title="Grid view">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
        </button>
        <button id="viewTable" onclick="setView('table')" class="filter-tab" title="Table view">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        </button>
    </div>
    <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Film
    </a>
</div>

<!-- ── GRID VIEW ── -->
<div id="gridView" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
    @php $grads = ['poster-grad-1','poster-grad-2','poster-grad-3','poster-grad-4','poster-grad-5','poster-grad-6']; @endphp
    @foreach($films as $i => $film)
    <div class="film-card film-row" data-status="{{ $film->is_now_showing ? 'tayang' : 'segera' }}" data-title="{{ strtolower($film->title) }}">
        <!-- Poster -->
        <div style="position:relative;">
            @if($film->poster_url)
                <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="film-poster"
                     onerror="this.outerHTML='<div class=\'film-poster {{ $grads[$i%6] }}\' style=\'display:flex;flex-direction:column;align-items:center;justify-content:center;\'><span style=\'font-size:42px;font-weight:900;color:rgba(255,255,255,0.5);\'>{{ strtoupper(substr($film->title,0,1)) }}</span><span style=\'font-size:11px;color:rgba(255,255,255,0.3);margin-top:6px;\'>'.$film->rating.'</span></div>'">
            @else
                <div class="film-poster {{ $grads[$i%6] }}" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                    <span style="font-size:42px;font-weight:900;color:rgba(255,255,255,0.5);">{{ strtoupper(substr($film->title,0,1)) }}</span>
                    <span style="font-size:11px;color:rgba(255,255,255,0.3);margin-top:6px;">{{ $film->rating }}</span>
                </div>
            @endif
            <!-- Status overlay -->
            <div style="position:absolute;top:8px;left:8px;">
                @if($film->is_now_showing)
                    <span class="badge badge-green" style="font-size:10px;padding:2px 7px;">Tayang</span>
                @else
                    <span class="badge badge-yellow" style="font-size:10px;padding:2px 7px;">Segera</span>
                @endif
            </div>
            <!-- Rating overlay -->
            <div style="position:absolute;top:8px;right:8px;">
                <span style="background:rgba(0,0,0,0.7);color:#fbbf24;font-size:11px;padding:2px 7px;border-radius:20px;font-weight:700;">⭐ {{ number_format($film->score,1) }}</span>
            </div>
        </div>
        <!-- Info -->
        <div class="p-3">
            <p class="text-white font-semibold text-sm leading-tight mb-1" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $film->title }}</p>
            <p class="text-gray-500 text-xs mb-3">{{ Str::limit($film->genre, 24) }}</p>
            <!-- Actions -->
            <div class="flex gap-1.5">
                <a href="{{ route('admin.films.edit', $film->id) }}" class="flex-1 btn btn-outline btn-sm justify-center" style="font-size:11px;">Edit</a>
                <form method="POST" action="{{ route('admin.films.toggle', $film->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="background:#1e1e30;color:#9ca3af;font-size:11px;padding:5px 8px;" title="Toggle status">⇄</button>
                </form>
                <button onclick="deleteFilm({{ $film->id }}, '{{ addslashes($film->title) }}')" class="btn btn-danger btn-sm" style="font-size:11px;padding:5px 8px;">✕</button>
                <form id="del-film-{{ $film->id }}" method="POST" action="{{ route('admin.films.destroy', $film->id) }}" class="hidden">@csrf @method('DELETE')</form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- ── TABLE VIEW ── -->
<div id="tableView" class="hidden card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Film</th><th>Genre</th><th>Durasi</th><th>Rating</th><th>Skor</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($films as $i => $film)
                <tr class="film-row" data-status="{{ $film->is_now_showing ? 'tayang' : 'segera' }}" data-title="{{ strtolower($film->title) }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="poster-wrap">
                                @if($film->poster_url)
                                    <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" style="border-radius:6px;"
                                         onerror="this.outerHTML='<div class=\'poster-fallback {{ $grads[$i%6] }}\' style=\'border-radius:6px;\'><span style=\'font-weight:800;font-size:18px;color:rgba(255,255,255,0.7);\'>{{ strtoupper(substr($film->title,0,1)) }}</span></div>'">
                                @else
                                    <div class="poster-fallback {{ $grads[$i%6] }}" style="border-radius:6px;">
                                        <span style="font-weight:800;font-size:18px;color:rgba(255,255,255,0.7);">{{ strtoupper(substr($film->title,0,1)) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="text-white font-semibold text-sm">{{ $film->title }}</p>
                                <p class="text-gray-500 text-xs">{{ Str::limit($film->synopsis, 55) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-gray-400 text-sm">{{ $film->genre }}</td>
                    <td class="text-gray-400 text-sm">{{ $film->duration }}</td>
                    <td><span class="badge badge-gray">{{ $film->rating }}</span></td>
                    <td class="text-yellow-400 font-bold">⭐ {{ number_format($film->score,1) }}</td>
                    <td>
                        @if($film->is_now_showing) <span class="badge badge-green badge-dot">Tayang</span>
                        @else <span class="badge badge-yellow badge-dot">Segera</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.films.edit', $film->id) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.films.toggle', $film->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm" style="background:#1e1e30;color:#9ca3af;" title="Toggle tayang/segera">⇄ Toggle</button>
                            </form>
                            <button onclick="deleteFilm({{ $film->id }}, '{{ addslashes($film->title) }}')" class="btn btn-danger btn-sm">Hapus</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script>
// View toggle
function setView(v) {
    const pref = localStorage.getItem('filmView') || 'grid';
    document.getElementById('gridView').classList.toggle('hidden', v === 'table');
    document.getElementById('tableView').classList.toggle('hidden', v === 'grid');
    document.getElementById('viewGrid').classList.toggle('active', v === 'grid');
    document.getElementById('viewTable').classList.toggle('active', v === 'table');
    localStorage.setItem('filmView', v);
}
// Restore view preference
setView(localStorage.getItem('filmView') || 'grid');

// Live search
document.getElementById('searchFilm').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.film-row').forEach(row => {
        row.style.display = row.dataset.title.includes(q) ? '' : 'none';
    });
});

// Filter tabs
document.querySelectorAll('#filmFilterTabs .filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('#filmFilterTabs .filter-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const f = this.dataset.filter;
        document.querySelectorAll('.film-row').forEach(row => {
            row.style.display = (f === 'all' || row.dataset.status === f) ? '' : 'none';
        });
    });
});

// Delete film via modal
function deleteFilm(id, title) {
    confirmAction(`Hapus film "${title}" secara permanen?`, () => {
        document.getElementById('del-film-' + id).submit();
    }, 'Hapus Film');
}
</script>
@endpush
