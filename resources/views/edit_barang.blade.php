@extends('layouts.app')

@section('title', 'Lumiere - Edit Buku')
@section('page_title', 'Edit Data Buku')

@section('content')
<div class="panel" style="max-width: 600px;">
    <div class="panel-header">
        <h2>Perbarui Informasi Buku</h2>
    </div>

    <form action="/barang/update/{{ $barang->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="nama_barang">Judul Buku</label>
            <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
        </div>
        
        <div class="form-group">
            <label for="stok">Jumlah Stok Saat Ini</label>
            <input type="number" id="stok" name="stok" class="form-control" value="{{ $barang->stok }}" required>
        </div>
        
        <div class="form-group">
            <label for="gambar">Ubah / Tambah Sampul Buku</label>
            @if($barang->gambar)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('uploads/buku/'.$barang->gambar) }}" style="height: 100px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                </div>
            @endif
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
            <small style="color:var(--text-muted);">Maks ukuran fle = 2MB. Biarkan kosong bila tak ingin ubah gambar.</small>
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary" style="background:#f97316;"><i class='bx bx-save'></i> Perbarui Data</button>
            <a href="/barang" class="btn" style="background:#f3f4f6; color:var(--text-main)"><i class='bx bx-arrow-back'></i> Kembali</a>
        </div>
    </form>
</div>
@endsection
