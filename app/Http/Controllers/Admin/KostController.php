<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\KostPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KostController extends Controller
{
    public function index()
    {
        $kosts = Kost::with('primaryPhoto')->get();
        return view('admin.kost.index', compact('kosts'));
    }

    public function create()
    {
        return view('admin.kost.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kost' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis' => 'required|in:putra,putri,campur',
            'jumlah_kamar' => 'required|integer|min:1',
            'ukuran_kamar' => 'required|string',
            'harga_per_bulan' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'peraturan' => 'nullable|string',
            'kontak_nama' => 'required|string',
            'kontak_telepon' => 'required|string',
            'status' => 'required|in:tersedia,penuh',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $kost = Kost::create($validated);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('kost-photos', 'public');
                KostPhoto::create([
                    'kost_id' => $kost->id,
                    'photo_path' => $path,
                    'is_primary' => $index === 0
                ]);
            }
        }

        return redirect()->route('admin.kost.index')->with('success', 'Kost berhasil ditambahkan!');
    }

    public function edit(Kost $kost)
    {
        return view('admin.kost.edit', compact('kost'));
    }

    public function update(Request $request, Kost $kost)
    {
        $validated = $request->validate([
            'nama_kost' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis' => 'required|in:putra,putri,campur',
            'jumlah_kamar' => 'required|integer|min:1',
            'ukuran_kamar' => 'required|string',
            'harga_per_bulan' => 'required|numeric|min:0',
            'fasilitas' => 'required|string',
            'peraturan' => 'nullable|string',
            'kontak_nama' => 'required|string',
            'kontak_telepon' => 'required|string',
            'status' => 'required|in:tersedia,penuh',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $kost->update($validated);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('kost-photos', 'public');
                KostPhoto::create([
                    'kost_id' => $kost->id,
                    'photo_path' => $path,
                    'is_primary' => $kost->photos->count() === 0 && $index === 0
                ]);
            }
        }

        return redirect()->route('admin.kost.index')->with('success', 'Kost berhasil diupdate!');
    }

    public function destroy(Kost $kost)
    {
        foreach ($kost->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
        }
        
        $kost->delete();
        return redirect()->route('admin.kost.index')->with('success', 'Kost berhasil dihapus!');
    }

    public function deletePhoto($id)
    {
        $photo = KostPhoto::findOrFail($id);
        Storage::disk('public')->delete($photo->photo_path);
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }
}