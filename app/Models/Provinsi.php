<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    use HasFactory;

    protected $table = 'provinsi'; // Kasih tahu nama tabelnya
    protected $guarded = []; // Biar bisa isi data massal
    public $timestamps = false; // Karena tabel ini nggak punya created_at & updated_at

    // Relasi: Satu provinsi punya banyak data harga
    public function harga_pangan()
    {
        return $this->hasMany(HargaPangan::class, 'provinsi_id');
    }
}