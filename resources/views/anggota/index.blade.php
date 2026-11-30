@extends('layouts.app')

@section('judul', 'Anggota')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 fw-bold mb-0">Anggota</h1>
        <a href="{{ route('anggota.create') }}" class="btn btn-dark btn-sm">Tambah Anggota</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="cari" value="{{ $cari }}" class="form-control"
                   placeholder="Cari nama atau email">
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
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Jumlah Pinjam</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->telepon ?? '-' }}</td>
                            <td>{{ $item->peminjaman_count }}</td>
                            <td class="text-end">
                                <a href="{{ route('anggota.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form method="POST" action="{{ route('anggota.destroy', $item) }}" class="d-inline form-hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Data anggota belum ada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $anggota->links() }}</div>
@endsection
