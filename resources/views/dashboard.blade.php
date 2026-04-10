@extends('layouts.app')

@section('title', 'Lumiere - Dashboard Admin')
@section('page_title', 'Dashboard Administrator')

@section('content')
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon-box icon-blue">
                <i class='bx bx-book'></i>
            </div>
            <div class="metric-info">
                <p>Total Katalog Buku</p>
                <h3>{{ $totalBuku }} Judul</h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon-box icon-green">
                <i class='bx bx-user'></i>
            </div>
            <div class="metric-info">
                <p>Anggota Siswa</p>
                <h3>{{ $totalAnggota }} Orang</h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon-box icon-orange">
                <i class='bx bx-transfer'></i>
            </div>
            <div class="metric-info">
                <p>Buku Sedang Dipinjam</p>
                <h3>{{ $transaksiBerjalan }} Buku</h3>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Peminjaman Terbaru</h2>
            <a href="/transaksi" class="btn btn-primary" style="background:#f3f4f6; color:#4f46e5; box-shadow:none;">
                Lihat Semua Laporan
            </a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Siswa Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $trx)
                <tr>
                    <td><strong>{{ $trx->user->name ?? '-' }}</strong></td>
                    <td>{{ $trx->barang->nama_barang ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tgl_pinjam)->format('d M Y') }}</td>
                    <td>
                        @if($trx->status === 'berjalan')
                            <span class="badge pending">Sedang Dipinjam</span>
                        @else
                            <span class="badge active">Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem;">Belum ada aktivitas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
