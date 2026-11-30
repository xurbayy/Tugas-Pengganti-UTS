<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    /** Daftar kategori beserta pencarian dan pagination. */
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();

        return view('kategori.index', [
            'kategori' => Kategori::when($cari, fn ($q) => $q->where('nama', 'like', "%{$cari}%"))
                ->withCount('buku')
                ->orderBy('nama')
                ->paginate(5)
                ->withQueryString(),
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return view('kategori.form', ['kategori' => new Kategori]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kategori::create($this->validasi($request));

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori): View
    {
        return view('kategori.form', ['kategori' => $kategori]);
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update($this->validasi($request, $kategori));

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $kategori->delete();

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil dihapus.');
    }

    /** Aturan validasi, nama unik kecuali untuk data yang sedang diubah. */
    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:kategori,nama,'.($kategori?->id ?? 'NULL')],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
