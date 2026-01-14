<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = [
        'kost_id',
        'nama_kamar',
        'harga_sewa',
        'status'
    ];

    // Relasi ke Kost
    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    // Relasi ke Penyewa
    public function penyewa()
    {
        return $this->hasOne(Penyewa::class);
    }

    // Relasi ke semua penyewa (history)
    public function penyewas()
    {
        return $this->hasMany(Penyewa::class);
    }
}