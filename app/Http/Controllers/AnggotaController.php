<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $query = User::where('role', 'siswa');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $data_anggota = $query->get();
        return view('anggota', compact('data_anggota', 'search'));
    }

    public function create()
    {
        return view('tambah_anggota');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa'
        ]);

        return redirect('/anggota')->with('success', 'Anggota/Siswa berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect('/anggota')->with('success', 'Anggota berhasil dihapus!');
    }
}
