<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TeknisiController extends Controller
{
    public function index()
    {
        $teknisis = Teknisi::withCount(['jadwals' => function ($q) {
            $q->whereMonth('tanggal', now()->month);
        }])->get();

        $jadwalHariIni = Jadwal::with(['customer', 'teknisi'])
            ->whereDate('tanggal', Carbon::today())
            ->orderBy('jam')->get()
            ->groupBy('teknisi_id');

        return view('teknisi.index', compact('teknisis', 'jadwalHariIni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string',
            'no_hp'   => 'required|string',
            'jabatan' => 'required|string',
        ]);
        Teknisi::create($request->all());
        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil ditambahkan');
    }

    public function update(Request $request, Teknisi $teknisi)
    {
        $teknisi->update($request->all());
        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil diupdate');
    }

    public function destroy(Teknisi $teknisi)
    {
        $teknisi->delete();
        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil dihapus');
    }
}