@extends('layouts.admin')

@section('title', 'Data Kamar - Admin Rentify.id')
@section('page-title', 'Data Kamar')

@section('content')
<div class="actions-bar">
    <a href="{{ route('admin.kost.create') }}" class="btn-add">+ Tambah Kamar Baru</a>
</div>

<div class="kost-table">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Kost</th>
                <th>Alamat</th>
                <th>Jenis</th>
                <th>Jumlah Kamar</th>
                <th>Harga/Bulan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kosts as $index => $kost)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($kost->primaryPhoto)
                            <img src="{{ asset('storage/' . $kost->primaryPhoto->photo_path) }}" alt="{{ $kost->nama_kost }}" class="table-image">
                        @else
                            <div class="no-image">No Image</div>
                        @endif
                    </td>
                    <td>{{ $kost->nama_kost }}</td>
                    <td>{{ Str::limit($kost->alamat, 40) }}</td>
                    <td>{{ ucfirst($kost->jenis) }}</td>
                    <td>{{ $kost->jumlah_kamar }}</td>
                    <td>Rp {{ number_format($kost->harga_per_bulan, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-badge {{ $kost->status === 'tersedia' ? 'status-tersedia' : 'status-penuh' }}">
                            {{ ucfirst($kost->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('kost.detail', $kost->id) }}" class="btn-action btn-view" target="_blank" title="Lihat">👁</a>
                            <a href="{{ route('admin.kost.edit', $kost->id) }}" class="btn-action btn-edit" title="Edit">✏️</a>
                            <form action="{{ route('admin.kost.destroy', $kost->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus kost ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Hapus">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #999;">
                        Belum ada data kamar. <a href="{{ route('admin.kost.create') }}" style="color: #2196F3;">Tambah kamar pertama</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('styles')
<style>
    .actions-bar {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .btn-add {
        padding: 12px 25px;
        background: #4CAF50;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 500;
        transition: background 0.3s;
    }

    .btn-add:hover {
        background: #45a049;
    }

    .kost-table {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #5c6f8c;
        color: white;
    }

    th {
        padding: 15px;
        text-align: left;
        font-weight: 500;
        white-space: nowrap;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }

    tbody tr:hover {
        background: #f9f9f9;
    }

    .table-image {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 5px;
    }

    .no-image {
        width: 80px;
        height: 60px;
        background: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        font-size: 12px;
        color: #999;
    }

    .status-badge {
        padding: 5px 15px;
        border-radius: 15px;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
    }

    .status-tersedia {
        background: #d4edda;
        color: #155724;
    }

    .status-penuh {
        background: #f8d7da;
        color: #721c24;
    }

    .action-buttons {
        display: flex;
        gap: 5px;
    }

    .btn-action {
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: transform 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-action:hover {
        transform: scale(1.1);
    }

    .btn-view {
        background: #64B5F6;
    }

    .btn-edit {
        background: #FFA726;
    }

    .btn-delete {
        background: #EF5350;
    }
</style>
@endpush
@endsection