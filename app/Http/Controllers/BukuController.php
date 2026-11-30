<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    /** Daftar buku beserta pencarian, filter kategori, dan pagination. */
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();
        $kategoriId = $request->input('kategori_id');

        return view('buku.index', [
            'buku' => Buku::with('kategori')
                ->when($cari, fn ($q) => $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('pengarang', 'like', "%{$cari}%"))
                ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
                ->orderBy('judul')
                ->paginate(5)
                ->withQueryString(),
            'kategori' => Kategori::orderBy('nama')->get(),
            'cari' => $cari,
            'kategoriId' => $kategoriId,
        ]);
    }

    public function create(): View
    {
        return view('buku.form', [
            'buku' => new Buku,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Buku::create($this->validasi($request));

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $buku->update($this->validasi($request));

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        if ($buku->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('gagal', 'Buku masih dipinjam, tidak bisa dihapus.');
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'judul' => ['required', 'string', 'max:150'],
            'pengarang' => ['required', 'string', 'max:100'],
            'penerbit' => ['nullable', 'string', 'max:100'],
            'tahun' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'stok' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);
    }
}
