@extends('layouts.admin')
@section('page-title', 'Detail Customer')
@section('page-subtitle', $customer->nama)

@section('content')
<div style="display: flex; justify-content: flex-end; margin-bottom: 24px;">
    <a href="{{ route('customer.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="grid-2">
    <div class="card">
        <h3 class="mb-10">Informasi Customer</h3>
        <p><strong>Nama:</strong> {{ $customer->nama }}</p>
        <p><strong>No HP:</strong> {{ $customer->no_hp }}</p>
        <p><strong>Alamat:</strong> {{ $customer->alamat ?? '-' }}</p>
        <p><strong>Catatan:</strong> {{ $customer->catatan ?? '-' }}</p>
        <p class="mt-10">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->no_hp) }}" target="_blank" class="btn btn-success">📱 WhatsApp</a>
        </p>
    </div>
    <div class="card">
        <h3 class="mb-10">Statistik</h3>
        <p><strong>Total Transaksi:</strong> {{ $customer->transaksis->count() }}</p>
        <p><strong>Total Belanja:</strong> Rp {{ number_format($customer->transaksis->sum('total')) }}</p>
    </div>
</div>

<div class="card">
    <h3 class="mb-10">Riwayat Transaksi</h3>
    <table>
        <tr><th>No Nota</th><th>Tanggal</th><th>Layanan</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
        @foreach($customer->transaksis as $t)
        <tr>
            <td>{{ $t->no_nota }}</td>
            <td>{{ $t->created_at->format('d/m/Y') }}</td>
            <td>{{ $t->items->pluck('layanan.nama_layanan')->implode(', ') }}</td>
            <td>Rp {{ number_format($t->total) }}</td>
            <td>
                @if($t->status == 'selesai') <span class="badge badge-success">Selesai</span>
                @elseif($t->status == 'belum_bayar') <span class="badge badge-danger">Belum Bayar</span>
                @elseif($t->status == 'pending') <span class="badge badge-warning">Pending</span>
                @else <span class="badge badge-info">Dikerjakan</span>
                @endif
            </td>
            <td><a href="{{ route('transaksi.show', $t) }}" class="btn btn-primary btn-sm">Detail</a></td>
        </tr>
        @endforeach
    </table>
</div>
@endsection