<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Kamar;
use App\Models\Penyewa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Kamar
        $totalKamar = Kamar::count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $kamarKosong = Kamar::where('status', 'kosong')->count();

        // Statistik Penyewa
        $penyewaAktif = Penyewa::where('status_sewa', 'aktif')->count();
        
        // Total Pembayaran Bulan Ini (dari penyewa aktif)
        $totalPembayaranBulanIni = Penyewa::where('status_sewa', 'aktif')
            ->join('kamars', 'penyewas.kamar_id', '=', 'kamars.id')
            ->sum('kamars.harga_sewa');

        // Data Kamar dengan relasi Kost
        $kamars = Kamar::with('kost')->latest()->get();

        // Data Penyewa dengan relasi Kamar
        $penyewas = Penyewa::with('kamar')->latest()->get();

        return view('admin.dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'kamarKosong',
            'penyewaAktif',
            'totalPembayaranBulanIni',
            'kamars',
            'penyewas'
        ));
    }
}