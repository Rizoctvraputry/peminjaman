@extends('layouts.app')

@section('title', 'Lumiere - Riwayat Peminjaman')
@section('page_title', 'Riwayat Peminjaman')

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Semua Riwayat Peminjaman</h2>
        <div class="filter-actions" style="display:flex; gap:10px;">
            <button class="btn" style="background: white; border: 1px solid #e5e7eb;"><i class='bx bx-filter'></i> Filter</button>
            <button class="btn btn-primary"><i class='bx bx-export'></i> Ekspor Data</button>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tenggat Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>#TRX-0982</td>
                <td><strong>Budi Santoso</strong></td>
                <td>Bumi Manusia - Pramoedya</td>
                <td>08 Apr 2026</td>
                <td>15 Apr 2026</td>
                <td><span class="badge pending">Berjalan</span></td>
            </tr>
            <tr>
                <td>#TRX-0980</td>
                <td><strong>Siti Aminah</strong></td>
                <td>Kalkulus Edisi 2</td>
                <td>05 Apr 2026</td>
                <td>12 Apr 2026</td>
                <td><span class="badge active">Dikembalikan</span></td>
            </tr>
            <tr>
                <td>#TRX-0975</td>
                <td><strong>Aldo Pratama</strong></td>
                <td>Sejarah Indonesia Modern</td>
                <td>01 Apr 2026</td>
                <td>08 Apr 2026</td>
                <td><span class="badge active">Dikembalikan</span></td>
            </tr>
            <tr>
                <td>#TRX-0950</td>
                <td><strong>Reza Rahadian</strong></td>
                <td>Laskar Pelangi</td>
                <td>20 Mar 2026</td>
                <td>27 Mar 2026</td>
                <td><span class="badge" style="background: #fee2e2; color: #ef4444;">Terlambat</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
