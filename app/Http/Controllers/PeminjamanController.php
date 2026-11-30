<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /** Daftar peminjaman beserta filter status dan pencarian. */
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();
        $status = $request->input('status');

        return view('peminjaman.index', [
            'peminjaman' => Peminjaman::with(['anggota', 'buku'])
                ->when($cari, fn ($q) => $q->whereHas('anggota', fn ($a) => $a->where('nama', 'like', "%{$cari}%"))
                    ->orWhereHas('buku', fn ($b) => $b->where('judul', 'like', "%{$cari}%")))
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest('tanggal_pinjam')
                ->paginate(5)
                ->withQueryString(),
            'anggota' => Anggota::orderBy('nama')->get(),
            'buku' => Buku::orderBy('judul')->get(),
            'cari' => $cari,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('peminjaman.form', [
            'peminjaman' => new Peminjaman(['tanggal_pinjam' => now()->toDateString()]),
            'anggota' => Anggota::orderBy('nama')->get(),
            'buku' => Buku::orderBy('judul')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        Peminjaman::create($data);
        $this->kurangiStok($data['buku_id'], $data['status']);

        return redirect()->route('peminjaman.index')->with('sukses', 'Peminjaman berhasil dicatat.');
    }

    public function edit(Peminjaman $peminjaman): View
    {
        return view('peminjaman.form', [
            'peminjaman' => $peminjaman,
            'anggota' => Anggota::orderBy('nama')->get(),
            'buku' => Buku::orderBy('judul')->get(),
        ]);
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $data = $this->validasi($request);
        $statusLama = $peminjaman->status;

        // Kembalikan stok buku lama kalau peminjaman sebelumnya masih berjalan.
        if ($statusLama === Peminjaman::STATUS_DIPINJAM) {
            $peminjaman->buku()->increment('stok');
        }

        $peminjaman->update($data);
        $this->kurangiStok($data['buku_id'], $data['status']);

        return redirect()->route('peminjaman.index')->with('sukses', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->sedangDipinjam()) {
            $peminjaman->buku()->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('sukses', 'Peminjaman berhasil dihapus.');
    }

    /** Kurangi stok buku sebanyak satu kalau statusnya masih dipinjam. */
    private function kurangiStok(int $bukuId, string $status): void
    {
        if ($status === Peminjaman::STATUS_DIPINJAM) {
            Buku::whereKey($bukuId)->decrement('stok');
        }
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id'],
            'buku_id' => ['required', 'exists:buku,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'status' => ['required', Rule::in([Peminjaman::STATUS_DIPINJAM, Peminjaman::STATUS_DIKEMBALIKAN])],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam',
                'required_if:status,'.Peminjaman::STATUS_DIKEMBALIKAN],
        ], [
            'tanggal_kembali.required_if' => 'Tanggal kembali wajib diisi kalau statusnya dikembalikan.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);
    }
}
