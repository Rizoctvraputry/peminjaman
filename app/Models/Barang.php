<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs'; // Nama tabel di database

    // Kolom yang boleh diisi (WAJIB ADA)
    protected $fillable = ['nama_barang', 'stok', 'gambar'];
}