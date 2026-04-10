@extends('layouts.app')

@section('title', 'Lumiere - Kelola Anggota')
@section('page_title', 'Daftar Anggota / Siswa')

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Data Pengguna (Siswa)</h2>
        <a href="/anggota/tambah" class="btn btn-primary"><i class='bx bx-user-plus'></i> Tambah Siswa Baru</a>
    </div>

    <!-- Search Form -->
    <div style="margin-bottom: 20px;">
        <form action="/anggota" method="GET" style="display: flex; gap: 10px; max-width: 450px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau email siswa..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary"><i class='bx bx-search'></i> Cari</button>
            @if(request('search'))
                <a href="/anggota" class="btn btn-danger" style="display:flex; align-items:center; padding:0 15px;"><i class='bx bx-x' style="font-size:1.2rem;"></i></a>
            @endif
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Anggota</th>
                <th>Email Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data_anggota as $item)
            <tr>
                <td><strong>#USR-{{ $item->id }}</strong></td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>
                    <a href="/anggota/hapus/{{ $item->id }}" class="btn btn-danger" onclick="return confirm('Hapus siswa ini dari sistem?')">
                        <i class='bx bx-trash'></i> Hapus
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 3rem;">
                    <i class='bx bx-group' style="font-size: 3rem; color: #cbd5e1; margin-bottom: 10px;"></i>
                    <p style="color: var(--text-muted)">Belum ada anggota (siswa) terdaftar.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
