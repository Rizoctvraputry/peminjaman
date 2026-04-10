@extends('layouts.app')

@section('title', 'Lumiere - Pinjam Buku')
@section('page_title', 'Form Peminjaman Baru')

@section('content')
<div class="panel" style="max-width: 600px;">
    <div class="panel-header">
        <h2>Catat Peminjaman</h2>
    </div>

    <form action="/transaksi/simpan" method="POST">
        @csrf

        @if(Auth::user()->role === 'admin')
        <div class="form-group">
            <label for="user_id">Pilih Siswa (Peminjam)</label>
            <select id="user_id" name="user_id" class="form-control" required style="cursor:pointer">
                <option value="">-- Pilih Anggota --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>
        @else
            <!-- Siswa cannot pick user, automatically mapped in controller -->
            <div style="background:var(--primary); color:white; padding:15px; border-radius:12px; margin-bottom:20px; font-weight:600;">
                <i class='bx bxs-user-badge'></i> Peminjaman atas nama: {{ Auth::user()->name }}
            </div>
        @endif

        <div class="form-group">
            <label for="barang_id">Pilih Buku Katalog</label>
            <select id="barang_id" name="barang_id" class="form-control" required style="cursor:pointer">
                <option value="">-- Pilih Buku --</option>
                @forelse($barangs as $buku)
                    <option value="{{ $buku->id }}" {{ (isset($buku_id) && $buku_id == $buku->id) ? 'selected' : '' }}>{{ $buku->nama_barang }} (Stok sisa: {{ $buku->stok }})</option>
                @empty
                    <option value="" disabled>Maaf, semua buku sedang habis / kosong.</option>
                @endforelse
            </select>
        </div>
        
        <div class="form-group">
            <label for="tenggat_waktu">Tenggat Pengembalian</label>
            <input type="date" id="tenggat_waktu" name="tenggat_waktu" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+7 days')) }}">
            <small style="color:var(--text-muted); display:block; margin-top:5px;">Secara default masa pinjam adalah 7 hari dari sekarang.</small>
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class='bx bx-check'></i> Konfirmasi Pinjam</button>
            <a href="/transaksi" class="btn" style="background:#f3f4f6; color:var(--text-main)"><i class='bx bx-arrow-back'></i> Batal</a>
        </div>
    </form>
</div>
@endsection
