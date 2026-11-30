<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Halaman utama setelah login, berisi ringkasan data. */
    public function index(): View
    {
        return view('dashboard', [
            'jumlahKategori' => Kategori::count(),
            'jumlahBuku' => Buku::count(),
            'jumlahAnggota' => Anggota::count(),
            'sedangDipinjam' => Peminjaman::where('status', Peminjaman::STATUS_DIPINJAM)->count(),
            'peminjamanTerbaru' => Peminjaman::with(['anggota', 'buku'])
                ->latest('tanggal_pinjam')
                ->take(5)
                ->get(),
        ]);
    }
}
