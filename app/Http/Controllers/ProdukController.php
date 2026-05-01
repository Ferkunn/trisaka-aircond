<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'semua');
        $query    = Produk::latest();
        if ($kategori !== 'semua') {
            $query->where('kategori', $kategori);
        }
        $produks = $query->get();
        return view('produk.index', compact('produks', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string',
            'kategori'    => 'required|in:ac_baru,ac_second,spare_part,freon',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
        ]);
        Produk::create($request->all());
        return redirect()->route('produk.index', ['kategori' => $request->kategori])
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
        ]);
        $produk->update($request->all());
        return redirect()->route('produk.index', ['kategori' => $produk->kategori])
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Produk $produk)
    {
        $kat = $produk->kategori;
        $produk->delete();
        return redirect()->route('produk.index', ['kategori' => $kat])
            ->with('success', 'Produk berhasil dihapus');
    }
}