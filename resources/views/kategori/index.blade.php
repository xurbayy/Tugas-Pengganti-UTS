@extends('layouts.app')

@section('judul', 'Kategori')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 fw-bold mb-0">Kategori</h1>
        <a href="{{ route('kategori.create') }}" class="btn btn-dark btn-sm">Tambah Kategori</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control"
                   placeholder="Cari nama kategori">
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
                        <th>Nama</th>
                        <th>Keterangan</th>
                        <th>Jumlah Buku</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td class="text-muted">{{ $item->keterangan ?? '-' }}</td>
                            <td>{{ $item->buku_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('kategori.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="{{ route('kategori.destroy', $item) }}" class="d-inline form-hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Data kategori belum ada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $kategori->links() }}</div>
@endsection
