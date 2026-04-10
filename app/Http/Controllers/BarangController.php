<?php

namespace App\Http\Controllers;

use App\Models\Barang; // Pastikan Model Barang sudah dibuat
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BarangController extends Controller
{
    // 1. Tampilan Daftar Barang
    public function index(Request $request)
    {
        $search = $request->search;
        if ($search) {
            $data_barang = Barang::where('nama_barang', 'like', "%{$search}%")->get();
        } else {
            $data_barang = Barang::all();
        }
        return view('tampil_barang', compact('data_barang', 'search'));
    }

    // 2. Tampilan Form Tambah
    public function create()
    {
        return view('tambah_barang');
    }

    // 3. Proses Simpan ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok'        => 'required|numeric',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/buku'), $filename);
            $data['gambar'] = $filename;
        }

        Barang::create($data);

        return redirect('/barang')->with('success', 'Buku baru beserta fotonya telah ditambahkan!');
    }

    // 4. Proses Hapus
    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect('/barang')->with('success', 'Buku telah dihapus dari katalog!');
    }

    // 5. Tampilan Form Edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('edit_barang', compact('barang'));
    }

    // 6. Proses Update ke Database
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok'        => 'required|numeric',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $barang = Barang::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($barang->gambar && file_exists(public_path('uploads/buku/' . $barang->gambar))) {
                unlink(public_path('uploads/buku/' . $barang->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/buku'), $filename);
            $data['gambar'] = $filename;
        }

        $barang->update($data);

        return redirect('/barang')->with('success', 'Data buku berhasil diperbarui!');
    }
}