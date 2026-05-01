@extends('layouts.admin')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Semua transaksi tercatat')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="filter-row" style="margin-bottom:0;">
            <form method="GET" class="filter-row" style="margin-bottom:0;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari customer..." style="width:200px;">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>✅ Lunas</option>
                    <option value="belum_bayar" {{ request('status')=='belum_bayar'?'selected':'' }}>🔴 Belum Bayar</option>
                    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>⏳ Pending</option>
                    <option value="dalam_pengerjaan" {{ request('status')=='dalam_pengerjaan'?'selected':'' }}>🔄 Proses</option>
                </select>
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            </form>
        </div>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </div>
    <table>
        <thead>
            <tr><th>ID</th><th>Customer</th><th>Layanan</th><th>Total</th><th>Bayar</th><th>Status</th><th>Tgl</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($transaksis as $t)
            <tr>
                <td style="font-weight:600;">#{{ str_pad($t->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $t->customer->nama }}</td>
                <td>{{ Str::limit($t->items->pluck('layanan.nama_layanan')->implode(', '), 25) }}</td>
                <td style="font-weight:600;">Rp {{ number_format($t->total) }}</td>
                <td><span class="badge badge-purple">{{ ucfirst($t->metode_bayar) }}</span></td>
                <td>
                    @if($t->status=='selesai')<span class="badge badge-success">lunas</span>
                    @elseif($t->status=='belum_bayar')<span class="badge badge-danger">belum bayar</span>
                    @elseif($t->status=='pending')<span class="badge badge-warning">pending</span>
                    @else<span class="badge badge-info">proses</span>
                    @endif
                </td>
                <td>{{ $t->created_at->format('d/m/y') }}</td>
                <td>
                    <a href="{{ route('transaksi.show', $t) }}" class="btn-icon" title="Detail">👁️</a>
                    <a href="{{ route('transaksi.nota', $t) }}" class="btn-icon" title="Nota">🧾</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:30px;">Belum ada transaksi</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-10">{{ $transaksis->appends(request()->query())->links() }}</div>
</div>
@endsection