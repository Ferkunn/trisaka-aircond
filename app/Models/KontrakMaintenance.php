<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class KontrakMaintenance extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_expired' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function getProgressAttribute()
    {
        $total  = $this->tanggal_mulai->diffInDays($this->tanggal_expired);
        $passed = $this->tanggal_mulai->diffInDays(now());
        if ($total <= 0) return 100;
        return min(100, round($passed / $total * 100));
    }

    public function getSisaHariAttribute()
    {
        return max(0, now()->diffInDays($this->tanggal_expired, false));
    }

    public function getJadwalLabelAttribute()
    {
        return match($this->jadwal_tipe) {
            'mingguan'  => 'Mingguan',
            '2_minggu'  => '2 Minggu',
            'bulanan'   => 'Bulanan',
            '3_bulan'   => '3 Bulan',
            '6_bulan'   => '6 Bulan',
            'tahunan'   => 'Tahunan',
            default     => $this->jadwal_tipe,
        };
    }
}