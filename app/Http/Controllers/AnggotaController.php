<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    /** Daftar anggota beserta pencarian dan pagination. */
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();

        return view('anggota.index', [
            'anggota' => Anggota::when($cari, fn ($q) => $q->where('nama', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%"))
                ->withCount('peminjaman')
                ->orderBy('nama')
                ->paginate(5)
                ->withQueryString(),
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return view('anggota.form', ['anggota' => new Anggota]);
    }

    public function store(Request $request): RedirectResponse
    {
        Anggota::create($this->validasi($request));

        return redirect()->route('anggota.index')->with('sukses', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota): View
    {
        return view('anggota.form', ['anggota' => $anggota]);
    }

    public function update(Request $request, Anggota $anggota): RedirectResponse
    {
        $anggota->update($this->validasi($request, $anggota));

        return redirect()->route('anggota.index')->with('sukses', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        if ($anggota->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('gagal', 'Anggota masih meminjam buku, tidak bisa dihapus.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')->with('sukses', 'Anggota berhasil dihapus.');
    }

    private function validasi(Request $request, ?Anggota $anggota = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:anggota,email,'.($anggota?->id ?? 'NULL')],
            'telepon' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
            'alamat' => ['required', 'string', 'max:255'],
        ], [
            'telepon.regex' => 'Telepon harus berupa 10 sampai 15 angka.',
        ]);
    }
}
