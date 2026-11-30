@extends('layouts.app')

@section('judul', 'Buku')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 fw-bold mb-0">Buku</h1>
        <a href="{{ route('buku.create') }}" class="btn btn-dark btn-sm">Tambah Buku</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-5 col-md-4">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control"
                   placeholder="Cari judul atau pengarang">
        </div>
        <div class="col-sm-4 col-md-3">
            <select name="kategori_id" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected($kategoriId == $k->id)>{{ $k->nama }}</option>
                @endforeach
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
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buku as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->judul }}</td>
                            <td>{{ $item->pengarang }}</td>
                            <td>{{ $item->kategori->nama }}</td>
                            <td>{{ $item->tahun ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $item->stok > 0 ? 'text-bg-secondary' : 'text-bg-danger' }}">
                                    {{ $item->stok }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('buku.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="{{ route('buku.destroy', $item) }}" class="d-inline form-hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Data buku belum ada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $buku->links() }}</div>
@endsection
