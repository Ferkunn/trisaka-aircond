@extends('layouts.admin')
@section('page-title', 'Laporan Owner')
@section('page-subtitle', 'Analisa bisnis lengkap')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="tabs">
            <a href="{{ route('laporan.index', ['periode'=>'hari']) }}"   class="tab {{ $periode=='hari'   ? 'active':'' }}">Hari Ini</a>
            <a href="{{ route('laporan.index', ['periode'=>'minggu']) }}" class="tab {{ $periode=='minggu' ? 'active':'' }}">Minggu</a>
            <a href="{{ route('laporan.index', ['periode'=>'bulan']) }}"  class="tab {{ $periode=='bulan'  ? 'active':'' }}">Bulan</a>
            <a href="{{ route('laporan.index', ['periode'=>'tahun']) }}"  class="tab {{ $periode=='tahun'  ? 'active':'' }}">Tahun</a>
        </div>
        <div class="flex">
            <form method="GET" class="flex">
                <input type="hidden" name="periode" value="custom">
                <input type="date" name="dari" value="{{ $dari }}" style="padding:6px;border:1px solid var(--border);border-radius:6px;font-size:12px;background:var(--gray-mid);color:var(--text);">
                <input type="date" name="sampai" value="{{ $sampai }}" style="padding:6px;border:1px solid var(--border);border-radius:6px;font-size:12px;background:var(--gray-mid);color:var(--text);">
                <button class="btn btn-ghost btn-sm">Filter</button>
            </form>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-top"><div class="stat-icon blue">💰</div></div>
        <div class="stat-value">Rp {{ number_format($totalPemasukan) }}</div>
        <div class="stat-label">Total Omzet</div>
        <div class="stat-sub">{{ $totalTransaksi }} transaksi</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><div class="stat-icon green">📋</div></div>
        <div class="stat-value">{{ $totalTransaksi }}</div>
        <div class="stat-label">Total Order</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><div class="stat-icon purple">📊</div></div>
        <div class="stat-value">Rp {{ number_format($rataRata) }}</div>
        <div class="stat-label">Rata-rata / Transaksi</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><div class="stat-icon orange">⚠️</div></div>
        <div class="stat-value" style="color:#ef4444;">Rp {{ number_format($totalBelumBayar) }}</div>
        <div class="stat-label">Piutang Belum Bayar</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><div class="stat-icon green">💹</div></div>
        <div class="stat-value" style="color:#16a34a;">Rp {{ number_format($estimasiProfit) }}</div>
        <div class="stat-label">Estimasi Profit</div>
        <div class="stat-sub">~50% margin</div>
    </div>
    <div class="stat-card">
        <div class="stat-top"><div class="stat-icon blue">👥</div></div>
        <div class="stat-value">{{ $customerUnique }}</div>
        <div class="stat-label">Customer Dilayani</div>
        <div class="stat-sub">Unique</div>
    </div>
</div>

<div class="grid-2">
    {{-- LAYANAN TERLARIS --}}
    <div class="card">
        <h3>🏆 Layanan Terlaris</h3>
        @php $totalQty = $layananLaku->sum('total_qty') ?: 1; @endphp
        @foreach($layananLaku as $i => $ll)
            <div class="rank-item">
                <div class="rank-num {{ $i==0?'gold':($i==1?'silver':($i==2?'bronze':'')) }}">{{ $i+1 }}</div>
                <div class="rank-info" style="flex:1;">
                    <div class="rank-name">{{ $ll->layanan->nama_layanan ?? '-' }}</div>
                    <div class="rank-sub">{{ $ll->total_qty }}× · Rp {{ number_format($ll->total_pendapatan) }}</div>
                    <div class="rank-bar"><div class="fill" style="width:{{ round($ll->total_qty/$totalQty*100) }}%"></div></div>
                </div>
                <div class="rank-pct">{{ round($ll->total_qty/$totalQty*100) }}%</div>
            </div>
        @endforeach
        @if($layananLaku->isEmpty())
            <p style="color:var(--text-light);text-align:center;padding:20px;">Belum ada data</p>
        @endif
    </div>

    {{-- CUSTOMER LOYAL --}}
    <div class="card">
        <h3>⭐ Customer Loyal</h3>
        @foreach($customerAktif as $i => $ca)
            <div class="rank-item">
                <div class="rank-num {{ $i==0?'gold':($i==1?'silver':($i==2?'bronze':'')) }}">{{ $i+1 }}</div>
                <div class="rank-info" style="flex:1;">
                    <div class="rank-name">{{ $ca->customer->nama ?? '-' }}</div>
                    <div class="rank-sub">{{ $ca->total_order }}× transaksi</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-weight:700;font-size:13px;">Rp {{ number_format($ca->total_belanja) }}</div>
                </div>
            </div>
        @endforeach
        @if($customerAktif->isEmpty())
            <p style="color:var(--text-light);text-align:center;padding:20px;">Belum ada data</p>
        @endif
    </div>
</div>

{{-- TEKNISI AKTIF --}}
<div class="card">
    <h3>👷 Teknisi Paling Aktif</h3>
    <table>
        <thead><tr><th>#</th><th>Teknisi</th><th>Total Job</th><th>Periode</th></tr></thead>
        <tbody>
            @forelse($teknisiAktif as $i => $ta)
            <tr>
                <td><div class="rank-num {{ $i==0?'gold':($i==1?'silver':($i==2?'bronze':'')) }}">{{ $i+1 }}</div></td>
                <td style="font-weight:600;">{{ $ta->teknisi->nama ?? '-' }}</td>
                <td><span class="badge badge-info">{{ $ta->total_job }} job</span></td>
                <td style="font-size:12px;color:var(--text-light);">{{ $dari }} s/d {{ $sampai }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:var(--text-light);">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
