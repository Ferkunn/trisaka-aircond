<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $guarded = [];

    public function transaksiProduks()
    {
        return $this->hasMany(TransaksiProduk::class);
    }

    public function getMarginAttribute()
    {
        if ($this->harga_beli > 0) {
            return round(($this->harga - $this->harga_beli) / $this->harga_beli * 100);
        }
        return 0;
    }

    public function getKategoriLabelAttribute()
    {
        return match($this->kategori) {
            'ac_baru'    => 'AC Baru',
            'ac_second'  => 'AC Second',
            'spare_part' => 'Spare Part',
            'freon'      => 'Freon',
            default      => $this->kategori,
        };
    }
}