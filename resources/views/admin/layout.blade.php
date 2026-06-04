<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Qursiku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', 'Segoe UI', sans-serif; }
        body { background: #080810; color: #e2e2f0; }

        /* ── Sidebar ── */
        .sidebar { width: 240px; min-height: 100vh; background: #0b0b16; border-right: 1px solid #1e1e30; transition: width 0.3s; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 10px 16px; border-radius: 10px; color: #6b6b8a; font-size: 14px; font-weight: 500; transition: all 0.2s; text-decoration: none; }
        .nav-link:hover { background: #1a1a2e; color: #fff; }
        .nav-link.active { background: linear-gradient(135deg, #E50914, #a0060e); color: #fff; box-shadow: 0 4px 15px rgba(229,9,20,0.3); }
        .nav-link svg { flex-shrink: 0; }

        /* ── Cards ── */
        .card { background: #0f0f1e; border: 1px solid #1e1e30; border-radius: 16px; }
        .card-sm { background: #0f0f1e; border: 1px solid #1e1e30; border-radius: 12px; }
        .stat-card { position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; border-radius: 50%; opacity: 0.07; }
        .stat-red::before { background: #E50914; }
        .stat-blue::before { background: #3b82f6; }
        .stat-green::before { background: #10b981; }
        .stat-purple::before { background: #8b5cf6; }

        /* ── Table ── */
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .data-table th { color: #6b6b8a; font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; padding: 14px 20px; text-align: left; background: #0b0b16; }
        .data-table th:first-child { border-radius: 10px 0 0 10px; }
        .data-table th:last-child { border-radius: 0 10px 10px 0; }
        .data-table td { padding: 14px 20px; border-bottom: 1px solid #13131f; vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tbody tr { transition: background 0.15s; }
        .data-table tbody tr:hover td { background: #13131f; }

        /* ── Badges ── */
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; letter-spacing: 0.03em; }
        .badge-green  { background: #052e16; color: #4ade80; border: 1px solid #14532d; }
        .badge-red    { background: #2d0505; color: #f87171; border: 1px solid #7f1d1d; }
        .badge-yellow { background: #2d1a00; color: #fbbf24; border: 1px solid #78350f; }
        .badge-blue   { background: #030e26; color: #60a5fa; border: 1px solid #1e3a8a; }
        .badge-gray   { background: #1a1a2e; color: #9ca3af; border: 1px solid #374151; }
        .badge-dot::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; display: inline-block; }

        /* ── Buttons ── */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; transition: all 0.2s; cursor: pointer; border: none; }
        .btn-primary { background: linear-gradient(135deg, #E50914, #a0060e); color: #fff; box-shadow: 0 4px 14px rgba(229,9,20,0.3); }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(229,9,20,0.4); }
        .btn-outline { background: transparent; color: #9ca3af; border: 1px solid #1e1e30; }
        .btn-outline:hover { background: #1a1a2e; color: #fff; border-color: #2d2d3f; }
        .btn-danger { background: #2d0505; color: #f87171; border: 1px solid #7f1d1d; }
        .btn-danger:hover { background: #3d0707; }
        .btn-success { background: #052e16; color: #4ade80; border: 1px solid #14532d; }
        .btn-success:hover { background: #063d1e; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }

        /* ── Forms ── */
        .form-input { background: #13131f; border: 1px solid #1e1e30; color: #e2e2f0; border-radius: 10px; padding: 11px 16px; width: 100%; font-size: 14px; transition: border-color 0.2s; outline: none; }
        .form-input:focus { border-color: #E50914; box-shadow: 0 0 0 3px rgba(229,9,20,0.1); }
        .form-input::placeholder { color: #4b4b6a; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #9494a8; margin-bottom: 6px; }
        select.form-input option { background: #13131f; }

        /* ── Poster ── */
        .poster-wrap { width: 48px; height: 68px; border-radius: 6px; overflow: hidden; flex-shrink: 0; position: relative; }
        .poster-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .poster-fallback { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .poster-lg { width: 80px; height: 112px; }

        /* ── Toast ── */
        #toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
        .toast { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-radius: 12px; font-size: 14px; font-weight: 500; min-width: 280px; max-width: 400px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); animation: slideIn 0.3s ease; }
        .toast-success { background: #0b2e17; border: 1px solid #14532d; color: #4ade80; }
        .toast-error { background: #2d0505; border: 1px solid #7f1d1d; color: #f87171; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(100%); } to { opacity: 1; transform: translateX(0); } }
        @keyframes slideOut { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(100%); } }

        /* ── Modal ── */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.75); z-index: 9998; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
        .modal-overlay.show { opacity: 1; pointer-events: all; }
        .modal-box { background: #0f0f1e; border: 1px solid #1e1e30; border-radius: 16px; padding: 32px; max-width: 400px; width: 90%; transform: scale(0.9); transition: transform 0.2s; }
        .modal-overlay.show .modal-box { transform: scale(1); }

        /* ── Search ── */
        .search-wrap { position: relative; }
        .search-wrap svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #6b6b8a; }
        .search-wrap input { padding-left: 38px; }

        /* ── Filter tabs ── */
        .filter-tab { padding: 6px 16px; border-radius: 20px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s; color: #6b6b8a; background: transparent; border: 1px solid transparent; }
        .filter-tab:hover { color: #fff; background: #1a1a2e; }
        .filter-tab.active { background: rgba(229,9,20,0.15); color: #E50914; border-color: rgba(229,9,20,0.3); }

        /* ── Poster grid ── */
        .film-card { background: #0f0f1e; border: 1px solid #1e1e30; border-radius: 14px; overflow: hidden; transition: all 0.25s; cursor: pointer; }
        .film-card:hover { border-color: rgba(229,9,20,0.4); transform: translateY(-4px); box-shadow: 0 12px 40px rgba(229,9,20,0.15); }
        .film-poster { width: 100%; aspect-ratio: 2/3; object-fit: cover; display: block; }
        .poster-grad-1 { background: linear-gradient(135deg, #1a1a4e 0%, #E50914 100%); }
        .poster-grad-2 { background: linear-gradient(135deg, #0d1b2a 0%, #e07b00 100%); }
        .poster-grad-3 { background: linear-gradient(135deg, #0d2d1a 0%, #00a651 100%); }
        .poster-grad-4 { background: linear-gradient(135deg, #1a0d2e 0%, #7b2ff7 100%); }
        .poster-grad-5 { background: linear-gradient(135deg, #2d0d1a 0%, #f72f9a 100%); }
        .poster-grad-6 { background: linear-gradient(135deg, #0d1a2d 0%, #2f8ef7 100%); }

        /* ── Progress bar ── */
        .progress { background: #1e1e30; border-radius: 999px; height: 6px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #E50914, #ff6b35); transition: width 1s ease; }

        /* ── User avatar ── */
        .avatar { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
    </style>
</head>
<body class="flex min-h-screen">

<!-- Toast container -->
<div id="toast-container"></div>

<!-- Confirm Modal -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal-box">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:#2d0505;">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p class="font-semibold text-white text-sm" id="modalTitle">Konfirmasi</p>
                <p class="text-gray-400 text-xs" id="modalSubtitle">Tindakan ini tidak dapat dibatalkan</p>
            </div>
        </div>
        <p class="text-gray-300 text-sm mb-6" id="modalMessage"></p>
        <div class="flex gap-3 justify-end">
            <button class="btn btn-outline" onclick="closeModal()">Batal</button>
            <button class="btn btn-danger" id="modalConfirmBtn">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<!-- Sidebar -->
<aside class="sidebar flex flex-col py-5 px-3 fixed top-0 left-0 h-full z-40" style="overflow-y:auto;">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 mb-8">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,#E50914,#a0060e);">
            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v8a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/></svg>
        </div>
        <div>
            <span class="text-white font-bold text-sm">Qursiku</span>
            <p class="text-gray-600 text-xs leading-none">Admin Panel</p>
        </div>
    </a>

    <p class="text-xs text-gray-700 uppercase tracking-widest px-3 mb-3 font-semibold">Menu</p>
    <nav class="flex flex-col gap-1 flex-1">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 14a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1v-5zm10 1a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
            Dashboard
        </a>
        <a href="{{ route('admin.films.index') }}" class="nav-link {{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/></svg>
            Kelola Film
            <span class="ml-auto text-xs font-bold px-2 py-0.5 rounded-full" style="background:rgba(229,9,20,0.15);color:#E50914;">{{ \App\Models\Film::count() }}</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Pengguna
            @php $banned = \App\Models\User::where('is_banned',true)->count(); @endphp
            @if($banned > 0)
                <span class="ml-auto text-xs font-bold px-2 py-0.5 rounded-full" style="background:#2d0505;color:#f87171;">{{ $banned }}</span>
            @endif
        </a>
    </nav>

    <!-- Admin info -->
    <div class="mt-6 pt-4 px-2" style="border-top:1px solid #1e1e30;">
        <div class="flex items-center gap-3 p-2 rounded-10">
            <div class="avatar" style="background:linear-gradient(135deg,#E50914,#7b0009);">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-600 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
            @csrf
            <button class="w-full text-left text-xs text-gray-600 hover:text-red-400 transition-colors px-2 py-1">← Keluar dari Panel</button>
        </form>
    </div>
</aside>

<!-- Main -->
<div class="flex-1 flex flex-col" style="margin-left:240px;">
    <!-- Topbar -->
    <header class="flex items-center justify-between px-8 py-4 sticky top-0 z-30" style="background:#080810cc; backdrop-filter:blur(10px); border-bottom:1px solid #1e1e30;">
        <div>
            <h1 class="text-lg font-bold text-white">@yield('page-title', 'Dashboard')</h1>
            <p class="text-xs text-gray-600">@yield('page-subtitle', 'Qursiku Admin Panel')</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-600 hidden md:block">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#1e1e30;">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
        </div>
    </header>

    <!-- Flash (auto-dismiss toast) -->
    @if(session('success') || session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                showToast('{{ addslashes(session("success")) }}', 'success');
            @endif
            @if(session('error'))
                showToast('{{ addslashes(session("error")) }}', 'error');
            @endif
        });
    </script>
    @endif

    <main class="px-8 pb-10 flex-1">
        @yield('content')
    </main>
</div>

<script>
// ── Toast ──────────────────────────────────────────────
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    const icon = type === 'success'
        ? '<svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>'
        : '<svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>';
    toast.className = `toast toast-${type}`;
    toast.innerHTML = icon + `<span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => { toast.style.animation = 'slideOut 0.3s ease forwards'; setTimeout(() => toast.remove(), 300); }, 4000);
}

// ── Confirm Modal ──────────────────────────────────────
let modalCallback = null;
function confirmAction(message, callback, title = 'Konfirmasi Tindakan') {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('confirmModal').classList.add('show');
    modalCallback = callback;
}
document.getElementById('modalConfirmBtn').addEventListener('click', function() {
    if (modalCallback) { modalCallback(); }
    closeModal();
});
function closeModal() {
    document.getElementById('confirmModal').classList.remove('show');
    modalCallback = null;
}
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// ── Live Search ────────────────────────────────────────
function liveSearch(inputId, rowsSelector) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll(rowsSelector).forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
}

// ── Filter tabs ────────────────────────────────────────
function setupFilterTabs(tabsId, rowsSelector, attr) {
    const tabs = document.getElementById(tabsId);
    if (!tabs) return;
    tabs.querySelectorAll('.filter-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            document.querySelectorAll(rowsSelector).forEach(row => {
                row.style.display = (filter === 'all' || row.dataset[attr] === filter) ? '' : 'none';
            });
        });
    });
}
</script>
@stack('scripts')
</body>
</html>
