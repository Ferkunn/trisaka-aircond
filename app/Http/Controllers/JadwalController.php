<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Customer;
use App\Models\Teknisi;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $jadwals = Jadwal::with(['customer', 'teknisi'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        $jadwalPerTanggal = $jadwals->groupBy(function ($item) {
            return $item->tanggal->format('Y-m-d');
        });

        $selectedDate = $request->get('date', now()->format('Y-m-d'));
        $jadwalSelected = Jadwal::with(['customer', 'teknisi'])
            ->whereDate('tanggal', $selectedDate)
            ->orderBy('jam')
            ->get();

        $customers = Customer::orderBy('nama')->get();
        $teknisis = Teknisi::orderBy('nama')->get();
        $layanans = Layanan::orderBy('nama_layanan')->get();

        return view('jadwal.index', compact(
            'jadwals', 'jadwalPerTanggal', 'bulan', 'tahun',
            'selectedDate', 'jadwalSelected', 'customers', 'teknisis', 'layanans'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'tanggal' => 'required|date',
            'layanan_nama' => 'required|string',
        ]);

        Jadwal::create($request->all());
        return redirect()->route('jadwal.index', ['date' => $request->tanggal])->with('success', 'Booking berhasil dibuat');
    }

    public function updateStatus(Request $request, Jadwal $jadwal)
    {
        $jadwal->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status jadwal diupdate');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->back()->with('success', 'Jadwal dihapus');
    }
}