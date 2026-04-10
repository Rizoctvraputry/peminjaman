<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use App\Models\User;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;

// Setup Users and Tables (Run once)
Route::get('/setup-users', function() {
    if (!Schema::hasColumn('users', 'role')) {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('siswa');
        });
    }

    if (!Schema::hasColumn('barangs', 'gambar')) {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('gambar')->nullable();
        });
    }

    if (!Schema::hasColumn('transaksis', 'denda')) {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->integer('denda')->default(0);
            $table->string('status_denda')->default('lunas');
        });
    }

    if (!Schema::hasTable('transaksis')) {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->date('tgl_pinjam');
            $table->date('tenggat_waktu');
            $table->date('tgl_kembali')->nullable();
            $table->string('status')->default('berjalan'); // berjalan, dikembalikan, terlambat
            $table->timestamps();
        });
    }
    
    User::firstOrCreate(['email' => 'admin@gmail.com'], [
        'name' => 'Administrator',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);

    User::firstOrCreate(['email' => 'siswa@gmail.com'], [
        'name' => 'Siswa Example',
        'password' => Hash::make('siswa123'),
        'role' => 'siswa'
    ]);

    // ==== SIMULASI DATA DENDA OTOMATIS ==== //
    $bukuDummy = Barang::firstOrCreate(['nama_barang' => 'Ensiklopedia Sejarah Dunia'], [
        'stok' => 3, 'gambar' => null
    ]);

    $siswaDemo = User::firstOrCreate(['email' => 'buditelat@gmail.com'], [
        'name' => 'Budi Sang Sering Telat',
        'password' => Hash::make('siswa123'),
        'role' => 'siswa'
    ]);

    // 1. Sedang Berjalan Tapi Telat (Denda Dinamis/Argo Sedang Jalan)
    if (!Transaksi::where('user_id', $siswaDemo->id)->where('status', 'berjalan')->exists()) {
        Transaksi::create([
            'user_id' => $siswaDemo->id,
            'barang_id' => $bukuDummy->id,
            'tgl_pinjam' => \Carbon\Carbon::now()->subDays(15),
            'tenggat_waktu' => \Carbon\Carbon::now()->subDays(8), // Sudah Telat 8 Hari lalu
            'status' => 'berjalan'
        ]);
        if($bukuDummy->stok > 0) { $bukuDummy->stok -= 1; $bukuDummy->save(); }
    }

    // 2. Sudah Selesai Kembali, Tapi Ninggalin Denda Belum Dibayar
    if (!Transaksi::where('user_id', $siswaDemo->id)->where('status', 'dikembalikan')->where('status_denda', 'belum_lunas')->exists()) {
        Transaksi::create([
            'user_id' => $siswaDemo->id,
            'barang_id' => $bukuDummy->id,
            'tgl_pinjam' => \Carbon\Carbon::now()->subDays(30),
            'tenggat_waktu' => \Carbon\Carbon::now()->subDays(23),
            'tgl_kembali' => \Carbon\Carbon::now()->subDays(20), // Waktu ngembaliin, telat 3 hari.
            'status' => 'dikembalikan',
            'denda' => 3000, 
            'status_denda' => 'belum_lunas'
        ]);
    }

    // 3. Sudah Dkembalikan dan Dendanya SUDAH Lunas dilunasi
    if (!Transaksi::where('user_id', $siswaDemo->id)->where('denda', 5000)->where('status_denda', 'lunas')->exists()) {
        Transaksi::create([
            'user_id' => $siswaDemo->id,
            'barang_id' => $bukuDummy->id,
            'tgl_pinjam' => \Carbon\Carbon::now()->subDays(40),
            'tenggat_waktu' => \Carbon\Carbon::now()->subDays(33),
            'tgl_kembali' => \Carbon\Carbon::now()->subDays(28), // Telat 5 Hari
            'status' => 'dikembalikan',
            'denda' => 5000, 
            'status_denda' => 'lunas'
        ]);
    }

    return "<h1>Setup Sukses & Simulasi Denda Telah Terisi!</h1><p>Data dummy terkait denda peminjaman sudah disuntikkan ke Laporan Admin.</p><a href='/login'>Ke Login</a>";
});

// Autentikasi
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Terlindungi
Route::middleware('auth')->group(function () {
    Route::get('/', function () { 
        return Auth::user()->role === 'siswa' ? redirect('/barang') : redirect('/dashboard'); 
    });

    // Dinamis Dashboard Dashboard
    Route::get('/dashboard', function () { 
        $user = Auth::user();
        $totalBuku = Barang::count();
        if ($user->role === 'admin') {
            $transaksiBerjalan = Transaksi::where('status', 'berjalan')->count();
            $totalAnggota = User::where('role', 'siswa')->count();
            $transaksiTerbaru = Transaksi::with(['user', 'barang'])->orderBy('created_at', 'desc')->take(3)->get();
            return view('dashboard', compact('totalBuku', 'transaksiBerjalan', 'totalAnggota', 'transaksiTerbaru'));
        } else {
            $pinjamanku = Transaksi::where('user_id', $user->id)->count();
            $transaksiTerbaru = Transaksi::with(['barang'])->where('user_id', $user->id)->orderBy('created_at', 'desc')->take(3)->get();
            return view('dashboard_siswa', compact('totalBuku', 'pinjamanku', 'transaksiTerbaru'));
        }
    });

    // Katalog
    Route::get('/barang', [BarangController::class, 'index']);
    
    // Transaksi (Peminjaman / Laporan)
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/tambah', [TransaksiController::class, 'create']);
    Route::post('/transaksi/simpan', [TransaksiController::class, 'store']);
    Route::get('/transaksi/acc/{id}', [TransaksiController::class, 'acc']);
    Route::get('/transaksi/tolak/{id}', [TransaksiController::class, 'tolak']);
    Route::get('/transaksi/kembali/{id}', [TransaksiController::class, 'kembali']);
    Route::get('/transaksi/lunas/{id}', [TransaksiController::class, 'lunasiDenda']);
    Route::get('/transaksi/hapus/{id}', [TransaksiController::class, 'destroy']);
    
    // Khusus Admin
    Route::get('/barang/tambah', [BarangController::class, 'create']);
    Route::post('/barang/simpan', [BarangController::class, 'store']);
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit']);
    Route::post('/barang/update/{id}', [BarangController::class, 'update']);
    Route::get('/barang/hapus/{id}', [BarangController::class, 'destroy']);

    Route::get('/anggota', [AnggotaController::class, 'index']);
    Route::get('/anggota/tambah', [AnggotaController::class, 'create']);
    Route::post('/anggota/simpan', [AnggotaController::class, 'store']);
    Route::get('/anggota/hapus/{id}', [AnggotaController::class, 'destroy']);
    
    // AI Chatbot Endpoint
    Route::post('/api/chat', function(Illuminate\Http\Request $request) {
        $message = strtolower($request->message);
        $response = "Maaf, LumiBot belum paham. Silakan tanyakan tentang 'buku', 'cara pinjam', 'aturan denda', atau 'kapan buka'.";

        if (strpos($message, 'buku') !== false) {
            $total = \App\Models\Barang::count();
            $response = "Saat ini perpustakaan kami menampung total $total judul buku. Silakan pilih menu 'Katalog Buku' untuk menjelajahi daftarnya secara visual!";
        } elseif (strpos($message, 'pinjam') !== false || strpos($message, 'cara') !== false) {
            $response = "Untuk meminjam buku, sangat gampang! Anda tinggal masuk ke halaman Katalog Buku, pilih buku yang Anda suka, lalu klik tombol 'Checkout Buku Ini'. Admin kami akan segera meng-ACC pesanan tersebut.";
        } elseif (strpos($message, 'denda') !== false || strpos($message, 'telat') !== false) {
            $response = "Jangan sampai telat mengembalikan buku ya! Setiap hari keterlambatan akan dikenakan tagihan denda otomatis sebesar Rp 1.000. Denda dapat dibayarkan secara tunai kepada Admin.";
        } elseif (strpos($message, 'jam') !== false || strpos($message, 'buka') !== false || strpos($message, 'admin') !== false) {
            $response = "Staf Admin dan Perpustakaan Lumiere siaga melayani Anda setiap hari Senin-Jumat dari jam 08:00 hingga 15:00 WIB waktu server lokal.";
        } elseif (strpos($message, 'halo') !== false || strpos($message, 'hai') !== false) {
            $response = "Halo juga sahabat perpus! Saya adalah LumiBot 🤖, AI cerdas yang siap membantu rutinitas membaca Anda. Ada yang bisa saya bantu hari ini?";
        }

        return response()->json(['reply' => $response]);
    });
});