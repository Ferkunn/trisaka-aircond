<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_pengerjaan' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(TransaksiItem::class);
    }

    public function produks()
    {
        return $this->hasMany(TransaksiProduk::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}