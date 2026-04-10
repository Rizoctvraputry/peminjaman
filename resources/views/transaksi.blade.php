@extends('layouts.app')

@section('title', 'Lumiere - Data Transaksi')
@section('page_title', Auth::user()->role === 'admin' ? 'Kelola Transaksi Peminjaman' : 'Laporan Peminjaman Saya')

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Riwayat Peminjaman Buku</h2>
        <a href="/transaksi/tambah" class="btn btn-primary"><i class='bx bx-book-add'></i> Pinjam Buku</a>
    </div>
    
    <div style="margin-bottom: 20px;">
        <form action="/transaksi" method="GET" style="display: flex; gap: 10px; max-width: 450px;">
            <input type="text" name="search" class="form-control" placeholder="Cari judul buku{{ Auth::user()->role === 'admin' ? ' atau nama peminjam' : '' }}..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary"><i class='bx bx-search'></i> Cari</button>
            @if(request('search'))
                <a href="/transaksi" class="btn btn-danger" style="display:flex; align-items:center; padding:0 15px;"><i class='bx bx-x' style="font-size:1.2rem;"></i></a>
            @endif
        </form>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                @if(Auth::user()->role === 'admin')
                <th>Nama Anggota</th>
                @endif
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Status</th>
                <th>Info Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $trx)
            @php
                $tenggat = \Carbon\Carbon::parse($trx->tenggat_waktu)->startOfDay();
                $now = \Carbon\Carbon::now()->startOfDay();
                $telat_berjalan = ($trx->status === 'berjalan' && $now->gt($tenggat)) ? $tenggat->diffInDays($now) : 0;
            @endphp
            <tr>
                @if(Auth::user()->role === 'admin')
                <td><strong>{{ $trx->user->name ?? 'Terhapus' }}</strong></td>
                @endif
                <td>{{ $trx->barang->nama_barang ?? 'Buku Terhapus' }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tgl_pinjam)->format('d M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tenggat_waktu)->format('d M Y') }}</td>
                <td>
                    @if($trx->status === 'menunggu_konfirmasi')
                        <span class="badge" style="background:#fef08a; color:#854d0e;"><i class='bx bx-time'></i> Menunggu ACC</span>
                    @elseif($trx->status === 'ditolak')
                        <span class="badge" style="background:#fee2e2; color:#991b1b;"><i class='bx bx-x'></i> Ditolak Admin</span>
                    @elseif($trx->status === 'berjalan')
                        <span class="badge pending"><i class='bx bx-layer'></i> Sedang Dipinjam</span>
                    @else
                        <span class="badge active"><i class='bx bx-check-double'></i> Dikembalikan</span>
                    @endif
                </td>
                <td>
                    @if($trx->status === 'berjalan')
                        @if($telat_berjalan > 0)
                            <span style="color:#ef4444; font-weight:bold; font-size:0.85rem;">
                                Telat {{ $telat_berjalan }} hari<br>
                                <span style="background:#fee2e2; padding:3px 6px; border-radius:5px; margin-top:3px; display:inline-block;">Rp {{ number_format($telat_berjalan * 1000, 0, ',', '.') }}</span>
                            </span>
                        @else
                            <span style="color:#94a3b8; font-size:0.8rem;">Aman</span>
                        @endif
                    @elseif(($trx->denda ?? 0) > 0)
                        <span style="font-weight:bold; color:var(--text-main); font-size:0.9rem;">Rp {{ number_format($trx->denda, 0, ',', '.') }}</span><br>
                        @if($trx->status_denda === 'belum_lunas')
                            <span class="badge" style="background:#fee2e2; color:#ef4444; margin-top:3px; display:inline-block;"><i class='bx bx-wallet-alt'></i> Belum Dibayar</span>
                        @else
                            <span class="badge" style="background:#ecfdf5; color:#10b981; margin-top:3px; display:inline-block;"><i class='bx bx-check-shield'></i> Lunas Dibayar</span>
                        @endif
                    @else
                        <span style="color:#10b981; font-weight:bold; font-size:0.85rem;"><i class='bx bx-check-circle'></i> Tepat Waktu</span>
                    @endif
                </td>
                <td style="display:flex; gap:5px; flex-wrap:wrap;">
                    @if(Auth::user()->role === 'admin')
                        @if($trx->status_denda === 'belum_lunas' && $trx->status === 'dikembalikan')
                            <a href="/transaksi/lunas/{{ $trx->id }}" class="btn btn-primary" style="background:#f59e0b; font-size:0.8rem; padding:6px 10px; width:100%; text-align:center; margin-bottom:4px;" onclick="return confirm('Konfirmasi bahwa uang denda tunai telah diserahkan siswa?')">
                                <i class='bx bx-money'></i> Tandai Lunas
                            </a>
                        @endif

                        @if($trx->status === 'menunggu_konfirmasi')
                            <a href="/transaksi/acc/{{ $trx->id }}" class="btn btn-primary" style="background:#3b82f6; font-size:0.8rem; padding:6px 10px;" onclick="return confirm('Berikan izin/ACC untuk peminjaman peminjaman ini?')">
                                <i class='bx bx-check'></i> ACC
                            </a>
                            <a href="/transaksi/tolak/{{ $trx->id }}" class="btn btn-danger" style="font-size:0.8rem; padding:6px 10px;" onclick="return confirm('Anda yakin menolak pesanan ini (stok akan kembali)?')">
                                <i class='bx bx-x'></i> Tolak
                            </a>
                        @elseif($trx->status === 'berjalan')
                            <a href="/transaksi/kembali/{{ $trx->id }}" class="btn btn-primary" style="background:#10b981; font-size:0.8rem; padding:6px 10px;" onclick="return confirm('Konfirmasi buku sudah dikembalikan secara fisik?')">
                                <i class='bx bx-check-double'></i> Selesai
                            </a>
                        @endif

                        <a href="/transaksi/hapus/{{ $trx->id }}" class="btn btn-danger" style="font-size:0.8rem; padding:6px 10px; flex-grow:1; text-align:center;" onclick="return confirm('Hapus catatan transaksi ini selamanya?')">
                            <i class='bx bx-trash'></i>
                        </a>
                    @else
                        <!-- if there's an action for siswa maybe cancel request? For now none -->
                        <span style="font-size: 0.85rem; color:var(--text-muted);">Tidak ada opsi</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" style="text-align: center; padding: 3rem;">
                    <i class='bx bx-notepad' style="font-size: 3rem; color: #cbd5e1; margin-bottom: 10px;"></i>
                    <p style="color: var(--text-muted)">Belum ada aktivitas pinjam-meminjam.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
