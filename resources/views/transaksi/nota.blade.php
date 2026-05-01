<!DOCTYPE html>
<html>
<head>
    <title>Nota {{ $transaksi->no_nota }}</title>
    <style>
        body { font-family: Arial; max-width: 400px; margin: 20px auto; font-size: 13px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; }
        table td { padding: 3px 0; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .no-print { margin: 20px 0; text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:10px 20px;font-size:16px;cursor:pointer;">🖨️ Print Nota</button>
        <a href="{{ route('transaksi.show', $transaksi) }}" style="padding:10px 20px;font-size:16px;">← Kembali</a>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $transaksi->customer->no_hp) }}?text={{ urlencode('Nota ' . $transaksi->no_nota . ' - Total: Rp ' . number_format($transaksi->total) . ' - Trisaka Aircond') }}" target="_blank" style="padding:10px 20px;font-size:16px;">📱 Kirim WA</a>
    </div>

    <div class="center">
        <h2>❄️ TRISAKA AIRCOND</h2>
        <p>Kontraktor AC Jogja Spesialis</p>
        <p>📱 WA: 0821-2422-3959</p>
    </div>
    <div class="line"></div>

    <table>
        <tr><td>No. Nota</td><td class="right">{{ $transaksi->no_nota }}</td></tr>
        <tr><td>Tanggal</td><td class="right">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Customer</td><td class="right">{{ $transaksi->customer->nama }}</td></tr>
        <tr><td>No HP</td><td class="right">{{ $transaksi->customer->no_hp }}</td></tr>
        @if($transaksi->customer->alamat)
        <tr><td>Alamat</td><td class="right">{{ $transaksi->customer->alamat }}</td></tr>
        @endif
    </table>
    <div class="line"></div>

    <p class="bold">LAYANAN:</p>
    <table>
        @foreach($transaksi->items as $item)
        <tr>
            <td>{{ $item->layanan->nama_layanan }} x{{ $item->qty }}</td>
            <td class="right">Rp {{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </table>

    @if($transaksi->produks->count())
    <p class="bold" style="margin-top:10px;">PRODUK:</p>
    <table>
        @foreach($transaksi->produks as $tp)
        <tr>
            <td>{{ $tp->produk->nama_produk }} x{{ $tp->qty }}</td>
            <td class="right">Rp {{ number_format($tp->subtotal) }}</td>
        </tr>
        @endforeach
    </table>
    @endif

    <div class="line"></div>
    <table>
        <tr><td>Subtotal</td><td class="right">Rp {{ number_format($transaksi->subtotal) }}</td></tr>
        @if($transaksi->diskon > 0)
        <tr><td>Diskon</td><td class="right">-Rp {{ number_format($transaksi->diskon) }}</td></tr>
        @endif
        <tr class="bold" style="font-size:16px;"><td>TOTAL</td><td class="right">Rp {{ number_format($transaksi->total) }}</td></tr>
    </table>
    <div class="line"></div>

    <table>
        <tr><td>Bayar</td><td class="right">{{ ucfirst($transaksi->metode_bayar) }}</td></tr>
        <tr><td>Status</td><td class="right">{{ strtoupper(str_replace('_', ' ', $transaksi->status)) }}</td></tr>
        @if($transaksi->tanggal_pengerjaan)
        <tr><td>Tgl Kerja</td><td class="right">{{ $transaksi->tanggal_pengerjaan->format('d/m/Y') }}</td></tr>
        @endif
        @if($transaksi->jadwals->first() && $transaksi->jadwals->first()->teknisi)
        <tr><td>Teknisi</td><td class="right">{{ $transaksi->jadwals->first()->teknisi->nama }}</td></tr>
        @endif
    </table>

    @if($transaksi->catatan)
    <div class="line"></div>
    <p><strong>Catatan:</strong> {{ $transaksi->catatan }}</p>
    @endif

    <div class="line"></div>
    <div class="center" style="margin-top:10px;">
        <p>Terima kasih telah mempercayakan</p>
        <p>AC Anda kepada Trisaka Aircond! 🧊</p>
        <p style="margin-top:5px;">Garansi service: 30 hari</p>
        <p>📱 wa.me/6282124223959</p>
    </div>
</body>
</html>