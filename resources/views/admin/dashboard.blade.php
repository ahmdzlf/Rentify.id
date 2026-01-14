@extends('layouts.admin')

@section('title', 'Dashboard - Admin Rentify.id')
@section('page-title', 'Dashboard')

@section('content')
<div class="dashboard-grid">
    <!-- Statistics Cards -->
    <div class="stats-row">
        <div class="stat-card">
            <h3>Total kamar</h3>
            <div class="stat-number">{{ $totalKamar }}</div>
            <div class="stat-details">
                <div>Kamar Terisi <span class="badge">{{ $kamarTerisi }}</span></div>
                <div>Kamar Kosong <span class="badge">{{ $kamarKosong }}</span></div>
            </div>
        </div>

        <div class="stat-card stat-card-blue">
            <h3>Penyewa Aktif:</h3>
            <div class="stat-number">{{ $penyewaAktif }}</div>
            <div class="stat-subtitle">Total Pembayaran Bulan Ini:</div>
            <div class="stat-price">Rp {{ number_format($totalPembayaranBulanIni, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="tables-row">
        <!-- Data Kamar -->
        <div class="data-table">
            <h2>Data Kamar</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nomor/Nama Kamar</th>
                        <th>Harga Sewa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamars as $kamar)
                        <tr>
                            <td>{{ $kamar->nama_kamar }}</td>
                            <td>Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-badge {{ $kamar->status === 'kosong' ? 'status-kosong' : 'status-terisi' }}">
                                    {{ ucfirst($kamar->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #999;">Belum ada data kamar</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Data Penyewa -->
        <div class="data-table">
            <h2>Data Penyewa</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Penyewah</th>
                        <th>Tgl Sewa</th>
                        <th>Status Sewa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penyewas as $penyewa)
                        <tr>
                            <td>{{ $penyewa->nama_penyewa }}</td>
                            <td>{{ $penyewa->tanggal_masuk->format('d-m-Y') }}</td>
                            <td>
                                <span class="status-badge {{ $penyewa->status_sewa === 'aktif' ? 'status-aktif' : 'status-nonaktif' }}">
                                    {{ ucfirst($penyewa->status_sewa) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #999;">Belum ada data penyewa</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    .dashboard-grid {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .stats-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .stat-card {
        background: #6b7fa0;
        color: white;
        padding: 30px;
        border-radius: 10px;
    }

    .stat-card-blue {
        background: #7a91b3;
    }

    .stat-card h3 {
        font-size: 24px;
        margin-bottom: 15px;
        font-weight: normal;
    }

    .stat-number {
        font-size: 48px;
        font-weight: bold;
        background: rgba(255,255,255,0.2);
        display: inline-block;
        padding: 10px 30px;
        border-radius: 25px;
        margin-bottom: 20px;
    }

    .stat-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 18px;
    }

    .badge {
        background: rgba(255,255,255,0.3);
        padding: 5px 15px;
        border-radius: 15px;
        margin-left: 10px;
    }

    .stat-subtitle {
        font-size: 18px;
        margin-top: 15px;
        margin-bottom: 10px;
    }

    .stat-price {
        font-size: 36px;
        font-weight: bold;
    }

    .tables-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .data-table h2 {
        font-size: 24px;
        color: #333;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #6b7fa0;
        color: white;
    }

    th {
        padding: 15px;
        text-align: left;
        font-weight: 500;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }

    tbody tr:hover {
        background: #f9f9f9;
    }

    .status-badge {
        padding: 5px 15px;
        border-radius: 15px;
        font-size: 14px;
        font-weight: 500;
    }

    .status-kosong {
        background: #fff3cd;
        color: #856404;
    }

    .status-terisi {
        background: #f8d7da;
        color: #721c24;
    }

    .status-aktif {
        background: #d4edda;
        color: #155724;
    }

    .status-nonaktif {
        background: #f8d7da;
        color: #721c24;
    }

    @media (max-width: 1024px) {
        .stats-row,
        .tables-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
@endsection