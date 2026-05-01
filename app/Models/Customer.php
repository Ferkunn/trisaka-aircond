<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $guarded = [];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function reminders()
    {
        return $this->hasMany(MaintenanceReminder::class);
    }

    public function kontraks()
    {
        return $this->hasMany(KontrakMaintenance::class);
    }

    public function getTipeLabelAttribute()
    {
        return match($this->tipe) {
            'reguler'  => 'Reguler',
            'kontrak'  => 'Kontrak',
            'korporat' => 'Korporat',
            'premium'  => 'Premium',
            default    => 'Reguler',
        };
    }

    public function getTipeBadgeAttribute()
    {
        return match($this->tipe) {
            'reguler'  => 'badge-info',
            'kontrak'  => 'badge-warning',
            'korporat' => 'badge-purple',
            'premium'  => 'badge-success',
            default    => 'badge-info',
        };
    }
}