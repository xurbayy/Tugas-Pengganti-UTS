@extends('layouts.app')

@section('judul', 'Peminjaman')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 fw-bold mb-0">Peminjaman</h1>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-dark btn-sm">Catat Peminjaman</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control"
                   placeholder="Cari anggota atau judul buku">
        </div>
        <div class="col-sm-4 col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-dark" type="submit">Cari</button>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjaman as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->anggota->nama }}</td>
                            <td>{{ $item->buku->judul }}</td>
                            <td>{{ $item->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>{{ $item->tanggal_kembali?->format('d-m-Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $item->sedangDipinjam() ? 'text-bg-warning' : 'text-bg-success' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('peminjaman.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="{{ route('peminjaman.destroy', $item) }}" class="d-inline form-hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $peminjaman->links() }}</div>
@endsection