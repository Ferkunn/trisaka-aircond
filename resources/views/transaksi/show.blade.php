@extends('layouts.admin')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', 'No. Nota: ' . $transaksi->no_nota)

@section('content')
<div style="display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 24px;">
    <a href="{{ route('transaksi.nota', $transaksi) }}" class="btn btn-success">🖨️ Cetak Nota</a>
    <a href="{{ route('transaksi.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="grid-2">
    <div class="card">
        <h3 class="mb-10">Info Transaksi</h3>
        <p><strong>No Nota:</strong> {{ $transaksi->no_nota }}</p>
        <p><strong>Tanggal:</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Tgl Pengerjaan:</strong> {{ $transaksi->tanggal_pengerjaan ? $transaksi->tanggal_pengerjaan->format('d/m/Y') : '-' }}</p>
        <p><strong>Jam:</strong> {{ $transaksi->jam_pengerjaan ?? '-' }}</p>
        <p><strong>Catatan:</strong> {{ $transaksi->catatan ?? '-' }}</p>
        <div class="mt-10">
            <strong>Status:</strong>
            <form action="{{ route('transaksi.updateStatus', $transaksi) }}" method="POST" style="display:inline">
                @csrf @method('PATCH')
                <select name="status" onchange="this.form.submit()" style="padding:5px;">
                    <option value="pending" {{ $transaksi->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="dalam_pengerjaan" {{ $transaksi->status == 'dalam_pengerjaan' ? 'selected' : '' }}>🔄 Dalam Pengerjaan</option>
                    <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    <option value="belum_bayar" {{ $transaksi->status == 'belum_bayar' ? 'selected' : '' }}>🔴 Belum Bayar</option>
                </select>
            </form>
        </div>
    </div>
    <div class="card">
        <h3 class="mb-10">Info Customer</h3>
        <p><strong>Nama:</strong> {{ $transaksi->customer->nama }}</p>
        <p><strong>No HP:</strong> {{ $transaksi->customer->no_hp }}</p>
        <p><strong>Alamat:</strong> {{ $transaksi->customer->alamat ?? '-' }}</p>
        <p><strong>Metode Bayar:</strong> {{ ucfirst($transaksi->metode_bayar) }}</p>
        @if($transaksi->jadwals->first() && $transaksi->jadwals->first()->teknisi)
        <p><strong>Teknisi:</strong> {{ $transaksi->jadwals->first()->teknisi->nama }}</p>
        @endif
    </div>
</div>

<div class="card">
    <h3 class="mb-10">Layanan</h3>
    <table>
        <tr><th>Layanan</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
        @foreach($transaksi->items as $item)
        <tr>
            <td>{{ $item->layanan->nama_layanan }}</td>
            <td>{{ $item->qty }}</td>
            <td>Rp {{ number_format($item->harga) }}</td>
            <td>Rp {{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </table>
</div>

@if($transaksi->produks->count())
<div class="card">
    <h3 class="mb-10">Produk</h3>
    <table>
        <tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
        @foreach($transaksi->produks as $tp)
        <tr>
            <td>{{ $tp->produk->nama_produk }}</td>
            <td>{{ $tp->qty }}</td>
            <td>Rp {{ number_format($tp->harga) }}</td>
            <td>Rp {{ number_format($tp->subtotal) }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endif

<div class="card" style="max-width:400px;">
    <h3 class="mb-10">Ringkasan</h3>
    <table>
        <tr><td>Subtotal</td><td class="text-right">Rp {{ number_format($transaksi->subtotal) }}</td></tr>
        <tr><td>Diskon</td><td class="text-right">-Rp {{ number_format($transaksi->diskon) }}</td></tr>
        <tr style="font-weight:bold;font-size:18px;"><td>TOTAL</td><td class="text-right">Rp {{ number_format($transaksi->total) }}</td></tr>
    </table>
</div>
@endsection