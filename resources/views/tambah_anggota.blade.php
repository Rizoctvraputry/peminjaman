@extends('layouts.app')

@section('title', 'Lumiere - Tambah Anggota')
@section('page_title', 'Tambah Anggota Baru')

@section('content')
<div class="panel" style="max-width: 600px;">
    <div class="panel-header">
        <h2>Formulir Pendaftaran Siswa</h2>
    </div>

    <form action="/anggota/simpan" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="Nama siswa..." required>
        </div>
        
        <div class="form-group">
            <label for="email">Alamat Email (Untuk Login)</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="siswa@gmail.com" required>
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi Sementara</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Daftarkan Siswa</button>
            <a href="/anggota" class="btn" style="background:#f3f4f6; color:var(--text-main)"><i class='bx bx-arrow-back'></i> Kembali</a>
        </div>
    </form>
</div>
@endsection
