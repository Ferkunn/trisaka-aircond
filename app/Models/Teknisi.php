<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    protected $guarded = [];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function getRatingStarsAttribute()
    {
        return number_format($this->rating, 1) . '★';
    }
}