@extends('admin.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . Auth::user()->name)

@section('content')
<div class="pt-6 space-y-6">

<!-- ── Stat cards ── -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="card card-sm p-5 stat-card stat-red">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(229,9,20,0.15);">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18"/></svg>
            </div>
            <span class="badge badge-red">Film</span>
        </div>
        <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_films'] }}</p>
        <p class="text-xs text-gray-500">{{ $stats['now_showing'] }} Tayang · {{ $stats['coming_soon'] }} Segera</p>
        <div class="mt-3 progress"><div class="progress-fill" style="width:{{ $stats['total_films'] > 0 ? ($stats['now_showing']/$stats['total_films']*100) : 0 }}%"></div></div>
    </div>
    <div class="card card-sm p-5 stat-card stat-blue">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(59,130,246,0.15);">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <span class="badge badge-blue">Users</span>
        </div>
        <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_users'] }}</p>
        <p class="text-xs text-gray-500">{{ $stats['banned_users'] }} diblokir · {{ $stats['total_users'] - $stats['banned_users'] }} aktif</p>
        @if($stats['total_users'] > 0)
        <div class="mt-3 progress"><div class="progress-fill" style="width:{{ (1-$stats['banned_users']/$stats['total_users'])*100 }}%; background:linear-gradient(90deg,#3b82f6,#60a5fa);"></div></div>
        @endif
    </div>
    <div class="card card-sm p-5 stat-card stat-green">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(16,185,129,0.15);">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
            </div>
            <span class="badge badge-green">Tiket</span>
        </div>
        <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_bookings'] }}</p>
        <p class="text-xs text-gray-500">Total transaksi</p>
        <div class="mt-3 progress"><div class="progress-fill" style="width:75%; background:linear-gradient(90deg,#10b981,#34d399);"></div></div>
    </div>
    <div class="card card-sm p-5 stat-card stat-purple">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:rgba(139,92,246,0.15);">
                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="badge" style="background:rgba(139,92,246,0.15);color:#a78bfa;border-color:rgba(139,92,246,0.3);">Revenue</span>
        </div>
        <p class="text-2xl font-bold text-white mb-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
        <p class="text-xs text-gray-500">Total pendapatan lunas</p>
        <div class="mt-3 progress"><div class="progress-fill" style="width:60%; background:linear-gradient(90deg,#8b5cf6,#a78bfa);"></div></div>
    </div>
</div>

<!-- ── Charts row ── -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <!-- Line chart -->
    <div class="card p-6 lg:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="font-semibold text-white">Aktivitas 7 Hari Terakhir</p>
                <p class="text-xs text-gray-500">Booking & pendapatan harian</p>
            </div>
            <span class="badge badge-gray">Live</span>
        </div>
        <canvas id="activityChart" height="120"></canvas>
    </div>
    <!-- Top Films -->
    <div class="card p-6">
        <p class="font-semibold text-white mb-1">Film Terpopuler</p>
        <p class="text-xs text-gray-500 mb-5">Berdasarkan jumlah booking</p>
        <div class="space-y-4">
            @forelse($topFilms as $i => $film)
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold w-5 text-center" style="color:{{ $i===0 ? '#fbbf24' : ($i===1 ? '#9ca3af' : ($i===2 ? '#cd7c3b' : '#4b4b6a')) }};">{{ $i+1 }}</span>
                <div class="poster-wrap" style="width:36px;height:50px;">
                    @if($film->poster_url)
                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-full object-cover" style="border-radius:6px;" onerror="this.parentElement.innerHTML='<div class=\'poster-fallback poster-grad-{{ ($i%6)+1 }}\' style=\'border-radius:6px;\'><span style=\'font-size:16px;font-weight:800;color:rgba(255,255,255,0.8);\'>{{ strtoupper(substr($film->title,0,1)) }}</span></div>'">
                    @else
                        <div class="poster-fallback poster-grad-{{ ($i%6)+1 }}" style="border-radius:6px;"><span style="font-size:16px;font-weight:800;color:rgba(255,255,255,0.8);">{{ strtoupper(substr($film->title,0,1)) }}</span></div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ $film->title }}</p>
                    <div class="progress mt-1" style="height:4px;"><div class="progress-fill" style="width:{{ $topFilms->first()->bookings_count > 0 ? ($film->bookings_count / $topFilms->first()->bookings_count * 100) : 0 }}%"></div></div>
                </div>
                <span class="text-xs text-gray-500 shrink-0">{{ $film->bookings_count }}x</span>
            </div>
            @empty
            <p class="text-sm text-gray-600">Belum ada data</p>
            @endforelse
        </div>
    </div>
</div>

<!-- ── Recent Bookings ── -->
<div class="card overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4" style="border-bottom:1px solid #1e1e30;">
        <div>
            <p class="font-semibold text-white">Booking Terbaru</p>
            <p class="text-xs text-gray-500">{{ $recent_bookings->count() }} transaksi terakhir</p>
        </div>
        <a href="#" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pengguna</th>
                    <th>Film</th>
                    <th>Kursi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_bookings as $b)
                <tr>
                    <td><span class="font-mono text-xs" style="color:#E50914;">{{ $b->booking_code }}</span></td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="avatar text-xs" style="background:{{ ['#1a1a4e','#1a0d2e','#0d2d1a','#2d0505'][$loop->index%4] }};width:28px;height:28px;font-size:11px;">{{ strtoupper(substr($b->user?->name??'?',0,1)) }}</div>
                            <div>
                                <p class="text-sm text-white font-medium leading-none">{{ $b->user?->name ?? '-' }}</p>
                                <p class="text-xs text-gray-500">{{ $b->user?->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-sm text-gray-300 max-w-32 truncate">{{ $b->film?->title ?? '-' }}</td>
                    <td class="text-sm text-gray-400">{{ implode(', ', $b->seats ?? []) }}</td>
                    <td class="font-semibold text-white text-sm">Rp {{ number_format($b->total_price,0,',','.') }}</td>
                    <td>
                        @if($b->status==='paid') <span class="badge badge-green badge-dot">Lunas</span>
                        @elseif($b->status==='pending') <span class="badge badge-yellow badge-dot">Pending</span>
                        @else <span class="badge badge-red badge-dot">Batal</span>
                        @endif
                    </td>
                    <td class="text-xs text-gray-500">{{ $b->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-gray-600 py-10">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('activityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [
            {
                label: 'Booking',
                data: {!! json_encode($chartBookings) !!},
                borderColor: '#E50914',
                backgroundColor: 'rgba(229,9,20,0.08)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#E50914',
                pointRadius: 4,
                borderWidth: 2,
                yAxisID: 'y',
            },
            {
                label: 'Revenue (ribu)',
                data: {!! json_encode(array_map(fn($v) => round($v/1000), $chartRevenue)) !!},
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139,92,246,0.05)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#8b5cf6',
                pointRadius: 4,
                borderWidth: 2,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { labels: { color: '#9494a8', font: { size: 12 }, boxWidth: 12 } },
            tooltip: {
                backgroundColor: '#0f0f1e',
                borderColor: '#1e1e30',
                borderWidth: 1,
                titleColor: '#fff',
                bodyColor: '#9494a8',
            }
        },
        scales: {
            x: { ticks: { color: '#6b6b8a', font: { size: 11 } }, grid: { color: '#1e1e30' } },
            y: { ticks: { color: '#6b6b8a', font: { size: 11 } }, grid: { color: '#1e1e30' }, position: 'left' },
            y1: { ticks: { color: '#6b6b8a', font: { size: 11 }, callback: v => 'Rp'+v+'k' }, grid: { display: false }, position: 'right' },
        }
    }
});
</script>
@endpush
