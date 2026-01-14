@extends('layouts.app')

@section('title', 'Rentify.id - Cari Kost Impian Anda')

@section('content')
<!-- Hero Section -->
<div class="hero">
    <div class="hero-content">
        <h1>Cari Kost</h1>
        <form action="{{ route('kost.search') }}" method="GET">
            <div class="search-box">
                <input type="text" name="search" placeholder="Cari Sekarang ..." value="{{ request('search') }}">
                <button type="submit" class="btn-primary">Cari Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- Kost Listing -->
<div class="container">
    @if(session('success'))
        <div style="background: #4CAF50; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f44336; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    @if($kosts->count() > 0)
        <div class="kost-grid">
            @foreach($kosts as $kost)
                <a href="{{ route('kost.detail', $kost->id) }}" class="kost-card">
                    @if($kost->primaryPhoto)
                        <img src="{{ asset('storage/' . $kost->primaryPhoto->photo_path) }}" alt="{{ $kost->nama_kost }}" class="kost-image">
                    @else
                        <img src="https://via.placeholder.com/280x200?text=No+Image" alt="{{ $kost->nama_kost }}" class="kost-image">
                    @endif
                    
                    <div class="kost-info">
                        <div class="kost-title">{{ $kost->nama_kost }}</div>
                        <div class="kost-address">
                            📍 {{ Str::limit($kost->alamat, 40) }}
                        </div>
                        <div class="kost-facilities">
                            🏠 {{ $kost->jumlah_kamar }} Kamar Tersedia
                        </div>
                        <div class="kost-facilities">
                            {{ Str::limit($kost->fasilitas, 50) }}
                        </div>
                        <div class="kost-price">Rp {{ number_format($kost->harga_per_bulan, 0, ',', '.') }}/bulan</div>
                        <button class="btn-detail">Lihat Detail</button>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 50px;">
            <h2 style="color: #999;">Tidak ada kost tersedia</h2>
            <p style="color: #666; margin-top: 10px;">Silakan coba pencarian lain atau kembali nanti.</p>
        </div>
    @endif
</div>

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 300px;
        display: flex;
        align-items: center;
    }
</style>
@endpush
@endsection