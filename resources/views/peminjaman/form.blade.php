@extends('layouts.app')

@section('judul', $peminjaman->exists ? 'Ubah Peminjaman' : 'Catat Peminjaman')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 fw-bold mb-3">{{ $peminjaman->exists ? 'Ubah Peminjaman' : 'Catat Peminjaman' }}</h1>

                    <form method="POST"
                          action="{{ $peminjaman->exists ? route('peminjaman.update', $peminjaman) : route('peminjaman.store') }}">
                        @csrf
                        @if ($peminjaman->exists)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="anggota_id" class="form-label">Anggota</label>
                            <select id="anggota_id" name="anggota_id"
                                    class="form-select @error('anggota_id') is-invalid @enderror" required>
                                <option value="">Pilih anggota</option>
                                @foreach ($anggota as $a)
                                    <option value="{{ $a->id }}" @selected(old('anggota_id', $peminjaman->anggota_id) == $a->id)>
                                        {{ $a->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('anggota_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="buku_id" class="form-label">Buku</label>
                            <select id="buku_id" name="buku_id"
                                    class="form-select @error('buku_id') is-invalid @enderror" required>
                                <option value="">Pilih buku</option>
                                @foreach ($buku as $b)
                                    <option value="{{ $b->id }}" @selected(old('buku_id', $peminjaman->buku_id) == $b->id)>
                                        {{ $b->judul }} (stok {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('buku_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                                       value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam?->format('Y-m-d')) }}"
                                       class="form-control @error('tanggal_pinjam') is-invalid @enderror" required>
                                @error('tanggal_pinjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                                       value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali?->format('Y-m-d')) }}"
                                       class="form-control @error('tanggal_kembali') is-invalid @enderror">
                                @error('tanggal_kembali')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                <option value="dipinjam" @selected(old('status', $peminjaman->status) === 'dipinjam')>Dipinjam</option>
                                <option value="dikembalikan" @selected(old('status', $peminjaman->status) === 'dikembalikan')>Dikembalikan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Stok buku berkurang satu saat statusnya dipinjam, dan kembali lagi saat dikembalikan.
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-dark" type="submit">Simpan</button>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection