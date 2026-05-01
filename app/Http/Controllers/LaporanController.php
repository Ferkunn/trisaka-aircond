<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulan');

        switch ($periode) {
            case 'hari':
                $dari   = now()->startOfDay()->format('Y-m-d');
                $sampai = now()->format('Y-m-d');
                break;
            case 'minggu':
                $dari   = now()->startOfWeek()->format('Y-m-d');
                $sampai = now()->format('Y-m-d');
                break;
            case 'tahun':
                $dari   = now()->startOfYear()->format('Y-m-d');
                $sampai = now()->format('Y-m-d');
                break;
            default: // bulan
                $dari   = now()->startOfMonth()->format('Y-m-d');
                $sampai = now()->format('Y-m-d');
        }

        if ($request->dari)   $dari   = $request->dari;
        if ($request->sampai) $sampai = $request->sampai;

        $endOfDay = Carbon::parse($sampai)->endOfDay();

        $totalPemasukan  = Transaksi::whereBetween('created_at', [$dari, $endOfDay])->sum('total');
        $totalLunas      = Transaksi::whereBetween('created_at', [$dari, $endOfDay])->where('status', 'selesai')->sum('total');
        $totalBelumBayar = Transaksi::whereBetween('created_at', [$dari, $endOfDay])->where('status', 'belum_bayar')->sum('total');
        $totalTransaksi  = Transaksi::whereBetween('created_at', [$dari, $endOfDay])->count();
        $rataRata        = $totalTransaksi > 0 ? round($totalPemasukan / $totalTransaksi) : 0;
        $estimasiProfit  = round($totalPemasukan * 0.5);
        $customerUnique  = Transaksi::whereBetween('created_at', [$dari, $endOfDay])
            ->distinct('customer_id')->count('customer_id');

        $layananLaku = TransaksiItem::select('layanan_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_pendapatan'))
            ->whereHas('transaksi', fn($q) => $q->whereBetween('created_at', [$dari, $endOfDay]))
            ->groupBy('layanan_id')->with('layanan')->orderByDesc('total_qty')->take(10)->get();

        $teknisiAktif = Jadwal::select('teknisi_id', DB::raw('COUNT(*) as total_job'))
            ->whereBetween('tanggal', [$dari, $sampai])
            ->whereNotNull('teknisi_id')
            ->groupBy('teknisi_id')->with('teknisi')->orderByDesc('total_job')->take(10)->get();

        $customerAktif = Transaksi::select('customer_id', DB::raw('COUNT(*) as total_order'), DB::raw('SUM(total) as total_belanja'))
            ->whereBetween('created_at', [$dari, $endOfDay])
            ->groupBy('customer_id')->with('customer')->orderByDesc('total_order')->take(10)->get();

        return view('laporan.index', compact(
            'dari', 'sampai', 'periode',
            'totalPemasukan', 'totalLunas', 'totalBelumBayar',
            'totalTransaksi', 'rataRata', 'estimasiProfit', 'customerUnique',
            'layananLaku', 'teknisiAktif', 'customerAktif'
        ));
    }
}