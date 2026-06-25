<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komoditas extends Model
{
    use HasFactory;

    protected $table = 'komoditas';
    protected $guarded = [];
    public $timestamps = false;

    // Relasi: Satu komoditas punya banyak data harga
    public function harga_pangan()
    {
        return $this->hasMany(HargaPangan::class, 'komoditas_id');
    }
}