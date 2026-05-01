<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;
use App\Models\Produk;
use App\Models\Teknisi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Layanan
        $layanans = [
            ['nama_layanan' => 'Service AC', 'harga' => 150000, 'estimasi_waktu' => '1-2 jam', 'catatan' => 'Cek dan perbaikan AC'],
            ['nama_layanan' => 'Cuci AC', 'harga' => 85000, 'estimasi_waktu' => '1 jam', 'catatan' => 'Deep cleaning indoor & outdoor'],
            ['nama_layanan' => 'Bongkar Pasang', 'harga' => 350000, 'estimasi_waktu' => '2-3 jam', 'catatan' => 'Pindah unit AC'],
            ['nama_layanan' => 'Instalasi Baru', 'harga' => 500000, 'estimasi_waktu' => '3-4 jam', 'catatan' => 'Pasang unit AC baru'],
            ['nama_layanan' => 'Isi Freon', 'harga' => 200000, 'estimasi_waktu' => '30 menit', 'catatan' => 'R32/R410A'],
            ['nama_layanan' => 'Kontrak Maintenance', 'harga' => 0, 'estimasi_waktu' => '-', 'catatan' => 'Villa/Kost/Office/Hotel - Harga negotiable'],
        ];
        foreach ($layanans as $l) { Layanan::create($l); }

        // Produk
        $produks = [
            ['kategori' => 'ac_baru', 'nama_produk' => 'AC Split 0.5 PK', 'merk' => 'Daikin', 'pk' => '0.5', 'stok' => 5, 'harga' => 3200000],
            ['kategori' => 'ac_baru', 'nama_produk' => 'AC Split 1 PK', 'merk' => 'Sharp', 'pk' => '1', 'stok' => 8, 'harga' => 4500000],
            ['kategori' => 'ac_baru', 'nama_produk' => 'AC Split 1.5 PK', 'merk' => 'LG', 'pk' => '1.5', 'stok' => 3, 'harga' => 5800000],
            ['kategori' => 'ac_baru', 'nama_produk' => 'AC Split 2 PK', 'merk' => 'Daikin', 'pk' => '2', 'stok' => 2, 'harga' => 8500000],
            ['kategori' => 'ac_second', 'nama_produk' => 'AC Second 1 PK', 'merk' => 'Panasonic', 'pk' => '1', 'stok' => 3, 'harga' => 1800000, 'kondisi' => 85],
            ['kategori' => 'ac_second', 'nama_produk' => 'AC Second 0.5 PK', 'merk' => 'Samsung', 'pk' => '0.5', 'stok' => 2, 'harga' => 1200000, 'kondisi' => 80],
            ['kategori' => 'spare_part', 'nama_produk' => 'Kapasitor AC', 'merk' => 'Universal', 'pk' => null, 'stok' => 20, 'harga' => 75000],
            ['kategori' => 'spare_part', 'nama_produk' => 'Remote AC Universal', 'merk' => 'Multi', 'pk' => null, 'stok' => 15, 'harga' => 50000],
            ['kategori' => 'spare_part', 'nama_produk' => 'Thermistor', 'merk' => 'Universal', 'pk' => null, 'stok' => 10, 'harga' => 85000],
            ['kategori' => 'spare_part', 'nama_produk' => 'Pipa AC 1/4 + 3/8 per meter', 'merk' => '-', 'pk' => null, 'stok' => 50, 'harga' => 85000],
        ];
        foreach ($produks as $p) { Produk::create($p); }

        // Teknisi
        $teknisis = [
            ['nama' => 'Andi Prasetyo', 'no_hp' => '081234567890', 'jabatan' => 'Teknisi Senior'],
            ['nama' => 'Rudi Hartono', 'no_hp' => '087654321098', 'jabatan' => 'Teknisi Junior'],
            ['nama' => 'Bagus Setiawan', 'no_hp' => '085678901234', 'jabatan' => 'Kepala Teknisi'],
            ['nama' => 'Doni Saputra', 'no_hp' => '089876543210', 'jabatan' => 'Teknisi Junior'],
        ];
        foreach ($teknisis as $t) { Teknisi::create($t); }
    }
}