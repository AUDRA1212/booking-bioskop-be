@extends('admin.layout')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')
@section('page-subtitle', $users->count().' pengguna terdaftar')

@section('content')
@php
$avatarColors = ['#1a1a4e','#1a0d2e','#0d2d1a','#2d0d1a','#0d1a2d','#2d1a00'];
@endphp

<div class="pt-6 space-y-4">

<!-- ── Stats mini ── -->
<div class="grid grid-cols-3 gap-4">
    <div class="card-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:rgba(59,130,246,0.15);">
            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-white">{{ $users->where('is_banned',false)->count() }}</p>
            <p class="text-xs text-gray-500">Pengguna Aktif</p>
        </div>
    </div>
    <div class="card-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:rgba(229,9,20,0.15);">
            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-white">{{ $users->where('is_banned',true)->count() }}</p>
            <p class="text-xs text-gray-500">Diblokir</p>
        </div>
    </div>
    <div class="card-sm p-4 flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background:rgba(16,185,129,0.15);">
            <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
        </div>
        <div>
            <p class="text-xl font-bold text-white">{{ $users->sum('bookings_count') }}</p>
            <p class="text-xs text-gray-500">Total Tiket Dibeli</p>
        </div>
    </div>
</div>

<!-- ── Toolbar ── -->
<div class="flex flex-wrap items-center gap-3">
    <div class="search-wrap flex-1 min-w-48 max-w-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input id="searchUser" class="form-input" placeholder="Cari nama atau email...">
    </div>
    <div id="userFilterTabs" class="flex items-center gap-1 p-1 rounded-xl" style="background:#0f0f1e;border:1px solid #1e1e30;">
        <button class="filter-tab active" data-filter="all">Semua</button>
        <button class="filter-tab" data-filter="aktif">Aktif</button>
        <button class="filter-tab" data-filter="banned">Diblokir</button>
    </div>
</div>

<!-- ── Table ── -->
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>No. HP</th>
                    <th>Tiket Dibeli</th>
                    <th>Total Spent</th>
                    <th>Bergabung</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr class="user-row" data-status="{{ $user->is_banned ? 'banned' : 'aktif' }}" data-name="{{ strtolower($user->name.' '.$user->email) }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="avatar" style="background:{{ $avatarColors[$i%6] }}; width:38px; height:38px;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            <div>
                                <p class="text-white font-semibold text-sm">{{ $user->name }}</p>
                                <p class="text-gray-500 text-xs">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-gray-400 text-sm">{{ $user->phone ?? '—' }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="text-white font-bold">{{ $user->bookings_count }}</span>
                            <span class="text-gray-500 text-xs">tiket</span>
                        </div>
                    </td>
                    <td>
                        @if($user->bookings_sum_total_price > 0)
                            <span class="text-green-400 font-semibold text-sm">Rp {{ number_format($user->bookings_sum_total_price,0,',','.') }}</span>
                        @else
                            <span class="text-gray-600 text-sm">—</span>
                        @endif
                    </td>
                    <td>
                        <div>
                            <p class="text-gray-300 text-sm">{{ $user->created_at->format('d M Y') }}</p>
                            <p class="text-gray-600 text-xs">{{ $user->created_at->diffForHumans() }}</p>
                        </div>
                    </td>
                    <td>
                        @if($user->is_banned)
                            <span class="badge badge-red badge-dot">Diblokir</span>
                        @else
                            <span class="badge badge-green badge-dot">Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            @if($user->is_banned)
                                <form method="POST" action="{{ route('admin.users.unban', $user->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">✓ Buka Blokir</button>
                                </form>
                            @else
                                <button onclick="banUser({{ $user->id }}, '{{ addslashes($user->name) }}')" class="btn btn-danger btn-sm">⊘ Blokir</button>
                                <form id="ban-form-{{ $user->id }}" method="POST" action="{{ route('admin.users.ban', $user->id) }}" class="hidden">@csrf</form>
                            @endif
                            <button onclick="deleteUser({{ $user->id }}, '{{ addslashes($user->name) }}')" class="btn btn-sm btn-outline" style="color:#6b6b8a;">Hapus</button>
                            <form id="del-user-{{ $user->id }}" method="POST" action="{{ route('admin.users.delete', $user->id) }}" class="hidden">@csrf @method('DELETE')</form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-16 text-center">
                        <svg class="w-12 h-12 text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-gray-500">Belum ada pengguna terdaftar</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script>
// Live search
document.getElementById('searchUser').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.user-row').forEach(row => {
        row.style.display = row.dataset.name.includes(q) ? '' : 'none';
    });
});

// Filter tabs
document.querySelectorAll('#userFilterTabs .filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('#userFilterTabs .filter-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const f = this.dataset.filter;
        document.querySelectorAll('.user-row').forEach(row => {
            row.style.display = (f === 'all' || row.dataset.status === f) ? '' : 'none';
        });
    });
});

function banUser(id, name) {
    confirmAction(`Blokir akun "${name}"? User tidak bisa login dan semua token dihapus.`, () => {
        document.getElementById('ban-form-' + id).submit();
    }, 'Blokir Pengguna');
}
function deleteUser(id, name) {
    confirmAction(`Hapus permanen akun "${name}"? Data booking ikut terhapus.`, () => {
        document.getElementById('del-user-' + id).submit();
    }, 'Hapus Pengguna');
}
</script>
@endpush
