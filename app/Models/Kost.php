<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KostPhoto;

class Kost extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kost',
        'alamat',
        'jenis',
        'jumlah_kamar',
        'ukuran_kamar',
        'harga_per_bulan',
        'fasilitas',
        'peraturan',
        'kontak_nama',
        'kontak_telepon',
        'status'
    ];

    // Relasi ke kamar
    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }

    // Relasi ke semua foto
    public function photos()
    {
        return $this->hasMany(KostPhoto::class, 'kost_id');
    }

    // Relasi ke foto utama
    public function primaryPhoto()
    {
        return $this->hasOne(KostPhoto::class, 'kost_id')
                    ->where('is_primary', true);
    }

    // Helper jumlah kamar terisi
    public function getKamarTerisiAttribute()
    {
        return $this->kamars()->where('status', 'terisi')->count();
    }

    // Helper jumlah kamar kosong
    public function getKamarKosongAttribute()
    {
        return $this->kamars()->where('status', 'kosong')->count();
    }
}
