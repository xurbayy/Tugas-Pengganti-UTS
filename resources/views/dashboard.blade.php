@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <h1 class="h4 fw-bold mb-4">Dashboard</h1>

    <div class="row g-3 mb-4">
        @foreach ([
            ['Kategori', $jumlahKategori, 'kategori.index'],
            ['Buku', $jumlahBuku, 'buku.index'],
            ['Anggota', $jumlahAnggota, 'anggota.index'],
            ['Sedang Dipinjam', $sedangDipinjam, 'peminjaman.index'],
        ] as [$label, $jumlah, $rute])
            <div class="col-6 col-lg-3">
                <a href="{{ route($rute) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small">{{ $label }}</div>
                            <div class="fs-3 fw-bold text-dark">{{ $jumlah }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Peminjaman Terbaru</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamanTerbaru as $item)
                        <tr>
                            <td>{{ $item->anggota->nama }}</td>
                            <td>{{ $item->buku->judul }}</td>
                            <td>{{ $item->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge {{ $item->sedangDipinjam() ? 'text-bg-warning' : 'text-bg-success' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
