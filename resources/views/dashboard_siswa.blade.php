@extends('layouts.app')

@section('title', 'Lumiere - Dashboard Siswa')
@section('page_title', 'Dashboard Siswa')

@section('content')
    <div style="background:linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 20px; padding: 2rem; color: white; display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem; box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);">
        <div>
            <h2 style="font-size: 2rem; margin-bottom: 5px;">Hai, {{ Auth::user()->name }} 👋</h2>
            <p style="opacity: 0.9; font-size: 1.1rem;">Selamat datang di Lumiere Library. Jelajahi pengetahuan hari ini!</p>
        </div>
        <div style="font-size: 5rem; opacity: 0.2;"><i class='bx bxs-book-reader'></i></div>
    </div>

    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon-box icon-blue">
                <i class='bx bx-book'></i>
            </div>
            <div class="metric-info">
                <p>Total Buku di Perpustakaan</p>
                <h3>{{ $totalBuku }} Judul</h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon-box icon-orange">
                <i class='bx bx-history'></i>
            </div>
            <div class="metric-info">
                <p>Riwayat Peminjaman Saya</p>
                <h3>{{ $pinjamanku }} Kali</h3>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h2>Peminjaman Terakhir Saya</h2>
            <a href="/transaksi" class="btn btn-primary" style="background:#f3f4f6; color:#4f46e5; box-shadow:none;">
                Lihat Rekap Lengkap
            </a>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $trx)
                <tr>
                    <td><strong>{{ $trx->barang->nama_barang ?? '-' }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($trx->tgl_pinjam)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tenggat_waktu)->format('d M Y') }}</td>
                    <td>
                        @if($trx->status === 'berjalan')
                            <span class="badge pending">Berjalan</span>
                        @else
                            <span class="badge active">Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem;">Anda belum pernah meminjam buku satupun. Ayo ke <a href="/barang" style="color:var(--primary)">Katalog Buku</a>!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
