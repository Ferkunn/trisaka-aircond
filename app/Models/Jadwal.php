<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function teknisi()
    {
        return $this->belongsTo(Teknisi::class);
    }
}