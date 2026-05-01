<?php

namespace App\Http\Controllers;

use App\Models\KontrakMaintenance;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KontrakController extends Controller
{
    public function index()
    {
        // Auto update status
        KontrakMaintenance::where('tanggal_expired', '<', today())
            ->where('status', '!=', 'expired')
            ->update(['status' => 'expired']);

        KontrakMaintenance::whereBetween('tanggal_expired', [today(), today()->addDays(30)])
            ->where('status', 'aktif')
            ->update(['status' => 'segera_habis']);

        $aktif       = KontrakMaintenance::with('customer')->where('status', 'aktif')->get();
        $segeraHabis = KontrakMaintenance::with('customer')->where('status', 'segera_habis')->get();
        $expired     = KontrakMaintenance::with('customer')->where('status', 'expired')->latest()->take(5)->get();
        $customers   = Customer::orderBy('nama')->get();

        return view('kontrak.index', compact('aktif', 'segeraHabis', 'expired', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'tanggal_mulai'    => 'required|date',
            'tanggal_expired'  => 'required|date|after:tanggal_mulai',
            'nilai_kontrak'    => 'required|numeric|min:0',
        ]);
        KontrakMaintenance::create($request->all());
        return redirect()->route('kontrak.index')->with('success', 'Kontrak berhasil ditambahkan');
    }

    public function perpanjang(Request $request, KontrakMaintenance $kontrak)
    {
        $request->validate([
            'tanggal_expired' => 'required|date',
            'nilai_kontrak'   => 'required|numeric|min:0',
        ]);
        $kontrak->update([
            'tanggal_expired' => $request->tanggal_expired,
            'nilai_kontrak'   => $request->nilai_kontrak,
            'status'          => 'aktif',
        ]);
        return redirect()->route('kontrak.index')->with('success', 'Kontrak berhasil diperpanjang');
    }

    public function destroy(KontrakMaintenance $kontrak)
    {
        $kontrak->delete();
        return redirect()->route('kontrak.index')->with('success', 'Kontrak dihapus');
    }
}