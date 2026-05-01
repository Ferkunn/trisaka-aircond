@extends('layouts.admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', now()->translatedFormat('l, d F Y'))

@section('content')
{{-- STAT CARDS --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon blue">💰</div>
            <span class="stat-change up">▲ hari ini</span>
        </div>
        <div class="stat-value">Rp {{ number_format($totalHariIni) }}</div>
        <div class="stat-label">Omzet Hari Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon green">📋</div>
            <span class="stat-change up">▲ {{ $transaksiHariIni }}</span>
        </div>
        <div class="stat-value">{{ $transaksiHariIni }}</div>
        <div class="stat-label">Order Hari Ini</div>
        <div class="stat-sub">{{ $pending }} pending dikonfirmasi</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon purple">👥</div>
            <span class="stat-change neutral">total</span>
        </div>
        <div class="stat-value">{{ $totalCustomer }}</div>
        <div class="stat-label">Total Customer</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon orange">👷</div>
            <span class="stat-change neutral">= stabil</span>
        </div>
        <div class="stat-value">{{ \App\Models\Teknisi::count() }}</div>
        <div class="stat-label">Teknisi Aktif</div>
        <div class="stat-sub">{{ $jadwalHariIni->pluck('teknisi_id')->unique()->count() }} bertugas hari ini</div>
    </div>
</div>

{{-- GRAFIK & LAYANAN --}}
<div class="grid-3">
    <div class="card">
        <div class="card-header">
            <h3>📈 Grafik Pemasukan — {{ now()->format('F Y') }}</h3>
            @php
                $bulanIni = \App\Models\Transaksi::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
            @endphp
            <span style="font-size:13px;color:var(--text-light);">Total: Rp {{ number_format($bulanIni) }}</span>
        </div>
        @php
            $dailyData = [];
            $maxVal = 1;
            for ($d = 1; $d <= now()->day; $d++) {
                $date = now()->startOfMonth()->addDays($d - 1);
                $val = \App\Models\Transaksi::whereDate('created_at', $date)->sum('total');
                $dailyData[$d] = $val;
                if ($val > $maxVal) $maxVal = $val;
            }
        @endphp
        <div class="chart-container">
            @foreach($dailyData as $day => $val)
                <div class="chart-bar" style="height: {{ $maxVal > 0 ? max(5, ($val / $maxVal) * 100) : 5 }}%;">
                    <div class="chart-tooltip">Tgl {{ $day }}: Rp {{ number_format($val) }}</div>
                </div>
            @endforeach
        </div>
        <div class="chart-labels">
            @foreach($dailyData as $day => $val)
                @if($day % 5 == 1 || $day == count($dailyData))
                    <span>{{ $day }}</span>
                @else
                    <span></span>
                @endif
            @endforeach
        </div>
    </div>

    <div class="card">
        <h3>🏆 Layanan Terlaris</h3>
        <small style="color:var(--text-light);">Bulan Ini</small>
        @php
            $layananTop = \App\Models\TransaksiItem::select('layanan_id', \Illuminate\Support\Facades\DB::raw('SUM(qty) as total_qty'))
                ->whereHas('transaksi', fn($q) => $q->whereMonth('created_at', now()->month))
                ->groupBy('layanan_id')
                ->with('layanan')
                ->orderByDesc('total_qty')
                ->take(5)->get();
            $totalLayanan = $layananTop->sum('total_qty') ?: 1;
        @endphp
        <div style="margin-top:14px;">
            @foreach($layananTop as $i => $lt)
                <div class="rank-item">
                    <div class="rank-num {{ $i == 0 ? 'gold' : ($i == 1 ? 'silver' : ($i == 2 ? 'bronze' : '')) }}">{{ $i + 1 }}</div>
                    <div class="rank-info" style="flex:1;">
                        <div class="rank-name">{{ $lt->layanan->nama_layanan ?? '-' }}</div>
                        <div class="rank-bar"><div class="fill" style="width:{{ round($lt->total_qty / $totalLayanan * 100) }}%"></div></div>
                    </div>
                    <div class="rank-pct">{{ round($lt->total_qty / $totalLayanan * 100) }}%</div>
                </div>
            @endforeach
            @if($layananTop->isEmpty())
                <p style="color:var(--text-light);font-size:13px;">Belum ada data bulan ini</p>
            @endif
        </div>
    </div>
</div>

{{-- TRANSAKSI TERBARU & JADWAL --}}
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3>🧾 Transaksi Terbaru</h3>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
        </div>
        <table>
            <thead>
                <tr><th>ID</th><th>Customer</th><th>Layanan</th><th>Total</th><th>Status</th><th>Tgl</th></tr>
            </thead>
            <tbody>
                @foreach($transaksiTerakhir as $t)
                <tr onclick="window.location='{{ route('transaksi.show', $t) }}'" style="cursor:pointer;">
                    <td style="font-weight:600;">#{{ str_pad($t->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ Str::limit($t->customer->nama, 15) }}</td>
                    <td>{{ Str::limit($t->items->pluck('layanan.nama_layanan')->implode(', '), 20) }}</td>
                    <td style="font-weight:600;">Rp {{ number_format($t->total) }}</td>
                    <td>
                        @if($t->status == 'selesai') <span class="badge badge-success">lunas</span>
                        @elseif($t->status == 'belum_bayar') <span class="badge badge-danger">belum bayar</span>
                        @elseif($t->status == 'pending') <span class="badge badge-warning">pending</span>
                        @else <span class="badge badge-info">proses</span>
                        @endif
                    </td>
                    <td>{{ $t->created_at->format('d/m') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($transaksiTerakhir->isEmpty())
            <p style="color:var(--text-light);font-size:13px;padding:20px;text-align:center;">Belum ada transaksi</p>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h3>📅 Jadwal Hari Ini</h3>
            <span class="badge badge-info">{{ $jadwalHariIni->count() }} Job</span>
        </div>
        @forelse($jadwalHariIni as $j)
            <div class="schedule-item">
                <div class="schedule-time">
                    <div class="time">{{ $j->jam ? \Carbon\Carbon::parse($j->jam)->format('H.i') : '--:--' }}</div>
                    <div class="period">WIB</div>
                </div>
                <div class="schedule-divider {{ $j->status == 'selesai' ? 'green' : ($j->status == 'dikerjakan' ? '' : 'orange') }}"></div>
                <div class="schedule-detail">
                    <div class="name">{{ $j->customer->nama ?? '-' }}</div>
                    <div class="desc">{{ $j->layanan_nama }}</div>
                </div>
                <div class="schedule-badge">
                    <span class="badge {{ $j->status == 'selesai' ? 'badge-success' : ($j->status == 'dikerjakan' ? 'badge-info' : 'badge-warning') }}">{{ $j->status }}</span>
                    @if($j->teknisi)
                        <div class="tech-avatar" title="{{ $j->teknisi->nama }}">{{ strtoupper(substr($j->teknisi->nama, 0, 2)) }}</div>
                    @endif
                </div>
            </div>
        @empty
            <p style="color:var(--text-light);font-size:13px;padding:20px;text-align:center;">Tidak ada jadwal hari ini</p>
        @endforelse
    </div>
</div>
@endsection