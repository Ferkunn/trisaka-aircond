<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Jadwal;
use App\Models\MaintenanceReminder;
use App\Models\TransaksiItem;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Omzet hari ini
        $totalHariIni  = Transaksi::whereDate('created_at', $today)->sum('total');
        $totalKemarin  = Transaksi::whereDate('created_at', $yesterday)->sum('total');
        $pctHariIni    = $totalKemarin > 0
            ? round(($totalHariIni - $totalKemarin) / $totalKemarin * 100)
            : 0;

        // Omzet bulan ini
        $totalBulanIni = Transaksi::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->sum('total');
        $targetOmzet   = Setting::get('target_omzet_bulanan', 80000000);
        $pctTarget     = $targetOmzet > 0
            ? round($totalBulanIni / $targetOmzet * 100)
            : 0;

        // Order hari ini
        $transaksiHariIni = Transaksi::whereDate('created_at', $today)->count();
        $pending          = Transaksi::where('status', 'pending')->count();

        // Total customer
        $totalCustomer = Customer::count();

        // Teknisi aktif
        $teknisiAktif = \App\Models\Teknisi::where('status', 'aktif')->count();

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::with(['customer', 'teknisi'])
            ->whereDate('tanggal', $today)
            ->orderBy('jam')->get();

        // Reminder
        $reminderOverdue = MaintenanceReminder::with('customer')
            ->where('status', 'pending')
            ->where('tanggal_reminder', '<', $today)->get();

        $reminderSegera = MaintenanceReminder::with('customer')
            ->where('status', 'pending')
            ->whereBetween('tanggal_reminder', [$today, $today->copy()->addDays(7)])->get();

        // Transaksi terbaru
        $transaksiTerakhir = Transaksi::with(['customer', 'items.layanan', 'jadwals.teknisi'])
            ->latest()->take(6)->get();

        // Layanan terlaris bulan ini
        $layananTop = TransaksiItem::select('layanan_id', DB::raw('SUM(qty) as total_qty'))
            ->whereHas('transaksi', fn($q) => $q->whereMonth('created_at', now()->month))
            ->groupBy('layanan_id')
            ->with('layanan')
            ->orderByDesc('total_qty')
            ->take(5)->get();

        return view('dashboard', compact(
            'totalHariIni', 'totalKemarin', 'pctHariIni',
            'totalBulanIni', 'targetOmzet', 'pctTarget',
            'transaksiHariIni', 'pending',
            'totalCustomer', 'teknisiAktif',
            'jadwalHariIni', 'reminderOverdue', 'reminderSegera',
            'transaksiTerakhir', 'layananTop'
        ));
    }
}