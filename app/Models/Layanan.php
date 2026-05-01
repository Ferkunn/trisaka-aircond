<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $guarded = [];

    public function transaksiItems()
    {
        return $this->hasMany(TransaksiItem::class);
    }
}