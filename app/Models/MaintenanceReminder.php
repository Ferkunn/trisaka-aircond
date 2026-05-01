<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceReminder extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_terakhir' => 'date',
        'tanggal_reminder' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}