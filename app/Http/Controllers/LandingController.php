<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Produk;

class LandingController extends Controller
{
    public function index()
    {
        $layanans = Layanan::all();
        $produkBaru = Produk::where('kategori', 'ac_baru')->take(6)->get();
        $produkSecond = Produk::where('kategori', 'ac_second')->take(6)->get();
        return view('landing', compact('layanans', 'produkBaru', 'produkSecond'));
    }
}