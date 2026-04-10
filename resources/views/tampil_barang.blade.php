@extends('layouts.app')

@section('title', 'Lumiere - Katalog Buku')
@section('page_title', 'Katalog Buku')

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Daftar Inventaris Buku</h2>
        @if(Auth::user()->role === 'admin')
        <a href="/barang/tambah" class="btn btn-primary"><i class='bx bx-plus'></i> Tambah Buku Baru</a>
        @endif
    </div>

    <!-- Search Form -->
    <div style="margin-bottom: 20px;">
        <form action="/barang" method="GET" style="display: flex; gap: 10px; max-width: 400px;">
            <input type="text" name="search" class="form-control" placeholder="Cari judul buku..." value="{{ $search ?? '' }}">
            <button type="submit" class="btn btn-primary"><i class='bx bx-search'></i> Cari</button>
            @if(request('search'))
                <a href="/barang" class="btn btn-danger" style="display:flex; align-items:center; padding:0 15px;"><i class='bx bx-x' style="font-size:1.2rem;"></i></a>
            @endif
        </form>
    </div>

    @if(session('success'))
        <div style="background: #ecfdf5; color: #10b981; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <i class='bx bx-check-circle'></i> {{ session('success') }}
        </div>
    @endif

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Buku</th>
                <th>Stok Tersedia</th>
    <div class="metrics-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; align-items: stretch; display: grid;">
        @forelse($data_barang as $item)
        <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.08); display: flex; flex-direction: column; transition: transform 0.3s; cursor:pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <!-- Book Cover Wrapper -->
            <div style="height: 300px; background: #e2e8f0; display: flex; justify-content: center; align-items: center; overflow: hidden; position: relative;">
                @if($item->gambar)
                    <img src="{{ asset('uploads/buku/'.$item->gambar) }}" style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
                @else
                    <i class='bx bxs-book-alt' style="font-size: 6rem; color: #94a3b8;"></i>
                    <span style="position: absolute; bottom: 10px; font-size: 0.8rem; color: #94a3b8;">No Cover</span>
                @endif
            </div>
            
            <!-- Book Information Wrapper -->
            <div style="padding: 18px; flex-grow: 1; display:flex; flex-direction:column;">
                <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 8px; color: var(--text-main); line-height: 1.3;">{{ $item->nama_barang }}</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
                    <i class='bx bx-layer'></i> Teredia: <span style="font-weight: 700; color: {{ $item->stok > 0 ? '#10b981' : '#ef4444' }}">{{ $item->stok }} Buku</span>
                </p>
                
                <div style="margin-top: auto; padding-top: 15px; border-top: 1px solid #f1f5f9;">
                    @if(Auth::user()->role === 'admin')
                        <div style="display:flex; gap:8px;">
                            <a href="/barang/edit/{{ $item->id }}" class="btn btn-primary" style="flex:1; text-align:center; background:#f97316; padding:10px; border-radius:8px; font-size: 0.9rem;"><i class='bx bx-edit'></i> Edit</a>
                            <a href="/barang/hapus/{{ $item->id }}" class="btn btn-danger" style="flex:1; text-align:center; padding:10px; border-radius:8px; font-size: 0.9rem;" onclick="return confirm('Hapus permanen buku ini dari katalog?')"><i class='bx bx-trash'></i> Hapus</a>
                        </div>
                    @else
                        @if($item->stok > 0)
                            <a href="/transaksi/tambah?buku_id={{ $item->id }}" class="btn btn-primary" style="width: 100%; text-align: center; border-radius:8px;"><i class='bx bx-cart-add'></i> Checkout Buku Ini</a>
                        @else
                            <button class="btn" style="width: 100%; cursor: not-allowed; background: #f1f5f9; color: #94a3b8; border-radius:8px;" disabled><i class='bx bx-x-circle'></i> Stok Lemari Habis</button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: white; border-radius: 12px; border: 2px dashed #cbd5e1;">
            <i class='bx bx-book-open' style="font-size: 4rem; color: #cbd5e1; margin-bottom: 15px;"></i>
            <h3 style="color: var(--text-main); margin-bottom: 5px;">Katalog Kosong</h3>
            <p style="color: var(--text-muted)">Belum ada buku yang dapat ditampilkan sesuai pencarian.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection