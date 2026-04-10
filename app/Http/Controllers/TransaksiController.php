<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->search;
        
        $query = Transaksi::with(['user', 'barang'])->orderBy('created_at', 'desc');

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        if ($search) {
            $query->where(function($q) use ($search, $user) {
                $q->whereHas('barang', function($subq) use ($search) {
                    $subq->where('nama_barang', 'like', "%{$search}%");
                });
                
                if ($user->role === 'admin') {
                    $q->orWhereHas('user', function($subq) use ($search) {
                        $subq->where('name', 'like', "%{$search}%");
                    });
                }
            });
        }
        
        $transaksi = $query->get();
        return view('transaksi', compact('transaksi', 'search'));
    }

    public function create(Request $request)
    {
        $users = User::where('role', 'siswa')->get();
        $barangs = Barang::where('stok', '>', 0)->get();
        $buku_id = $request->query('buku_id');
        return view('tambah_transaksi', compact('users', 'barangs', 'buku_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tenggat_waktu' => 'required|date'
        ]);

        $user_id = Auth::user()->role === 'admin' ? $request->user_id : Auth::user()->id;

        $barang = Barang::find($request->barang_id);
        if($barang->stok <= 0) return back()->with('error', 'Stok buku habis!');
        
        $barang->stok -= 1;
        $barang->save();

        Transaksi::create([
            'user_id' => $user_id,
            'barang_id' => $request->barang_id,
            'tgl_pinjam' => date('Y-m-d'),
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => Auth::user()->role === 'admin' ? 'berjalan' : 'menunggu_konfirmasi'
        ]);

        $msg = Auth::user()->role === 'admin' ? 'Transaksi langsung disetujui (Berjalan)!' : 'Checkout sukses! Menunggu ACC (Persetujuan) dari Admin.';
        return redirect('/transaksi')->with('success', $msg);
    }

    public function acc($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if($transaksi->status === 'menunggu_konfirmasi') {
            $transaksi->status = 'berjalan';
            $transaksi->save();
            return back()->with('success', 'Peminjaman telah di-ACC!');
        }
        return back();
    }

    public function tolak($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if($transaksi->status === 'menunggu_konfirmasi') {
            $barang = Barang::find($transaksi->barang_id);
            if ($barang) {
                $barang->stok += 1;
                $barang->save();
            }
            $transaksi->status = 'ditolak';
            $transaksi->save();
            return back()->with('success', 'Peminjaman telah Anda tolak.');
        }
        return back();
    }

    public function kembali($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        if($transaksi->status === 'berjalan') {
            $barang = Barang::find($transaksi->barang_id);
            if ($barang) {
                $barang->stok += 1;
                $barang->save();
            }
            
            // Perhitungan Denda (Rp 1.000 / Hari)
            $tenggat = \Carbon\Carbon::parse($transaksi->tenggat_waktu)->startOfDay();
            $sekarang = \Carbon\Carbon::now()->startOfDay();
            
            if ($sekarang->gt($tenggat)) {
                $telatHari = $tenggat->diffInDays($sekarang);
                $transaksi->denda = $telatHari * 1000;
                $transaksi->status_denda = 'belum_lunas';
            } else {
                $transaksi->denda = 0;
                $transaksi->status_denda = 'lunas';
            }
            
            $transaksi->status = 'dikembalikan';
            $transaksi->tgl_kembali = date('Y-m-d');
            $transaksi->save();
            return redirect('/transaksi')->with('success', 'Buku telah diterima kembali!');
        }

        return redirect('/transaksi')->with('error', 'Buku memang sudah dikembalikan.');
    }

    public function lunasiDenda($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if($transaksi->status_denda === 'belum_lunas') {
            $transaksi->status_denda = 'lunas';
            $transaksi->save();
            return back()->with('success', 'Uang pelunasan berhasil dikonfirmasi! Catatan denda telah lunas.');
        }
        return back();
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if(in_array($transaksi->status, ['berjalan', 'menunggu_konfirmasi'])) {
            $barang = Barang::find($transaksi->barang_id);
            if($barang) {
                $barang->stok += 1;
                $barang->save();
            }
        }
        $transaksi->delete();
        return redirect('/transaksi')->with('success', 'Catatan transaksi telah dihapus!');
    }
}
