<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $kosts = Kost::with('primaryPhoto')->where('status', 'tersedia')->get();
        return view('home', compact('kosts'));
    }

    public function show($id)
    {
        $kost = Kost::with('photos')->findOrFail($id);
        return view('detail', compact('kost'));
    }

    public function search(Request $request)
    {
        $query = Kost::with('primaryPhoto')->where('status', 'tersedia');
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama_kost', 'like', '%' . $request->search . '%')
                    ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        }

        $kosts = $query->get();
        return view('home', compact('kosts'));
    }
}