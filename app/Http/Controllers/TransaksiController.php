<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Layanan;
use App\Models\Produk;
use App\Models\Teknisi;
use App\Models\TransaksiItem;
use App\Models\TransaksiProduk;
use App\Models\Jadwal;
use App\Models\MaintenanceReminder;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('customer');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->search) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->search}%");
            });
        }

        $transaksis = $query->latest()->paginate(20);
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        $layanans = Layanan::orderBy('nama_layanan')->get();
        $produks = Produk::where('stok', '>', 0)->orderBy('nama_produk')->get();
        $teknisis = Teknisi::orderBy('nama')->get();

        $noNota = 'TRX-' . date('Y') . '-' . str_pad(Transaksi::count() + 1, 4, '0', STR_PAD_LEFT);

        return view('transaksi.create', compact('customers', 'layanans', 'produks', 'teknisis', 'noNota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'metode_bayar' => 'required|in:cash,transfer,qris,hutang',
            'status' => 'required|in:selesai,belum_bayar,pending,dalam_pengerjaan',
        ]);

        $subtotal = 0;

        // Hitung subtotal layanan
        if ($request->layanan_id) {
            foreach ($request->layanan_id as $i => $lid) {
                $layanan = Layanan::find($lid);
                $qty = $request->layanan_qty[$i] ?? 1;
                $subtotal += $layanan->harga * $qty;
            }
        }

        // Hitung subtotal produk
        if ($request->produk_id) {
            foreach ($request->produk_id as $i => $pid) {
                $produk = Produk::find($pid);
                $qty = $request->produk_qty[$i] ?? 1;
                $subtotal += $produk->harga * $qty;
            }
        }

        $diskon = $request->diskon ?? 0;

        if ($request->manual_total && $request->manual_total > 0) {
            $total = $request->manual_total;
        } else {
            $total = $subtotal - $diskon;
        }

        $noNota = 'TRX-' . date('Y') . '-' . str_pad(Transaksi::count() + 1, 4, '0', STR_PAD_LEFT);

        $transaksi = Transaksi::create([
            'no_nota' => $noNota,
            'customer_id' => $request->customer_id,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total,
            'manual_total' => $request->manual_total,
            'metode_bayar' => $request->metode_bayar,
            'status' => $request->status,
            'tanggal_pengerjaan' => $request->tanggal_pengerjaan,
            'jam_pengerjaan' => $request->jam_pengerjaan,
            'catatan' => $request->catatan,
        ]);

        // Simpan items layanan
        if ($request->layanan_id) {
            foreach ($request->layanan_id as $i => $lid) {
                $layanan = Layanan::find($lid);
                $qty = $request->layanan_qty[$i] ?? 1;
                TransaksiItem::create([
                    'transaksi_id' => $transaksi->id,
                    'layanan_id' => $lid,
                    'qty' => $qty,
                    'harga' => $layanan->harga,
                    'subtotal' => $layanan->harga * $qty,
                ]);
            }
        }

        // Simpan produk
        if ($request->produk_id) {
            foreach ($request->produk_id as $i => $pid) {
                $produk = Produk::find($pid);
                $qty = $request->produk_qty[$i] ?? 1;
                TransaksiProduk::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $pid,
                    'qty' => $qty,
                    'harga' => $produk->harga,
                    'subtotal' => $produk->harga * $qty,
                ]);
                // Kurangi stok
                $produk->decrement('stok', $qty);
            }
        }

        // Buat jadwal jika ada tanggal pengerjaan
        if ($request->tanggal_pengerjaan) {
            $layananNama = '';
            if ($request->layanan_id) {
                $names = Layanan::whereIn('id', $request->layanan_id)->pluck('nama_layanan')->toArray();
                $layananNama = implode(', ', $names);
            }

            Jadwal::create([
                'transaksi_id' => $transaksi->id,
                'customer_id' => $request->customer_id,
                'teknisi_id' => $request->teknisi_id,
                'tanggal' => $request->tanggal_pengerjaan,
                'jam' => $request->jam_pengerjaan,
                'layanan_nama' => $layananNama,
                'catatan' => $request->catatan,
                'status' => 'booking',
            ]);
        }

        // Buat reminder maintenance (3 bulan dari sekarang)
        if ($request->layanan_id) {
            $layananNama = Layanan::whereIn('id', $request->layanan_id)->pluck('nama_layanan')->implode(', ');
            MaintenanceReminder::create([
                'customer_id' => $request->customer_id,
                'transaksi_id' => $transaksi->id,
                'layanan_nama' => $layananNama,
                'tanggal_terakhir' => $request->tanggal_pengerjaan ?? now(),
                'tanggal_reminder' => Carbon::parse($request->tanggal_pengerjaan ?? now())->addMonths(3),
                'status' => 'pending',
            ]);
        }

        return redirect()->route('transaksi.show', $transaksi)->with('success', 'Transaksi berhasil disimpan');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'items.layanan', 'produks.produk', 'jadwals.teknisi']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $transaksi->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status berhasil diupdate');
    }

    public function nota(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'items.layanan', 'produks.produk', 'jadwals.teknisi']);
        return view('transaksi.nota', compact('transaksi'));
    }
}