@extends('layouts.admin')

@section('title', 'Data Penyewa - Admin Rentify.id')
@section('page-title', 'Data Penyewa')

@section('content')
<div class="coming-soon">
    <div class="coming-soon-content">
        <div class="icon">🚧</div>
        <h2>Fitur Sedang Dalam Pengembangan</h2>
        <p>Halaman Data Penyewa sedang dalam tahap pengembangan dan akan segera hadir.</p>
        <p>Untuk saat ini, Anda dapat mengelola data kamar kost melalui menu <strong>Data Kamar</strong>.</p>
        <a href="{{ route('admin.kost.index') }}" class="btn-back">Kelola Data Kamar</a>
    </div>
</div>

@push('styles')
<style>
    .coming-soon {
        min-height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 50px;
    }

    .coming-soon-content {
        max-width: 600px;
    }

    .icon {
        font-size: 80px;
        margin-bottom: 30px;
    }

    .coming-soon h2 {
        font-size: 32px;
        color: #333;
        margin-bottom: 20px;
    }

    .coming-soon p {
        font-size: 18px;
        color: #666;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .btn-back {
        display: inline-block;
        margin-top: 30px;
        padding: 15px 40px;
        background: #2196F3;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 16px;
        transition: background 0.3s;
    }

    .btn-back:hover {
        background: #1976D2;
    }
</style>
@endpush
@endsection