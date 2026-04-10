@extends('layouts.app')

@section('title', 'Lumiere - Tambah Buku')
@section('page_title', 'Tambah Buku Baru')

@section('content')
<div class="panel" style="max-width: 600px;">
    <div class="panel-header">
        <h2>Formulir Data Buku</h2>
    </div>

    <form action="/barang/simpan" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="nama_barang">Judul Buku</label>
            <input type="text" id="nama_barang" name="nama_barang" class="form-control" placeholder="Masukkan judul buku..." required>
        </div>
        
        <div class="form-group">
            <label for="stok">Jumlah Stok</label>
            <input type="number" id="stok" name="stok" class="form-control" placeholder="10" required>
        </div>
        
        <div class="form-group">
            <label for="gambar">Upload Sampul/Foto Buku (Opsional)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
            <small style="color:var(--text-muted);">Format: JPG, PNG. Rekomendasi rasio potret. Maks=2MB.</small>
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Simpan Buku</button>
            <a href="/barang" class="btn" style="background:#f3f4f6; color:var(--text-main)"><i class='bx bx-arrow-back'></i> Kembali</a>
        </div>
    </form>
</div>
@endsection
