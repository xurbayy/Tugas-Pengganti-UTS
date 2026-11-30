@extends('layouts.app')

@section('judul', $buku->exists ? 'Ubah Buku' : 'Tambah Buku')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 fw-bold mb-3">{{ $buku->exists ? 'Ubah Buku' : 'Tambah Buku' }}</h1>

                    <form method="POST"
                          action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}">
                        @csrf
                        @if ($buku->exists)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select id="kategori_id" name="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}" @selected(old('kategori_id', $buku->kategori_id) == $k->id)>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}"
                                       class="form-control @error('judul') is-invalid @enderror" maxlength="150" required>
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $buku->tahun) }}"
                                       class="form-control @error('tahun') is-invalid @enderror"
                                       min="1900" max="{{ date('Y') + 1 }}">
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="pengarang" class="form-label">Pengarang</label>
                                <input type="text" id="pengarang" name="pengarang"
                                       value="{{ old('pengarang', $buku->pengarang) }}"
                                       class="form-control @error('pengarang') is-invalid @enderror"
                                       maxlength="100" required>
                                @error('pengarang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="penerbit" class="form-label">Penerbit</label>
                                <input type="text" id="penerbit" name="penerbit"
                                       value="{{ old('penerbit', $buku->penerbit) }}"
                                       class="form-control @error('penerbit') is-invalid @enderror" maxlength="100">
                                @error('penerbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok ?? 1) }}"
                                       class="form-control @error('stok') is-invalid @enderror"
                                       min="0" max="9999" required>
                                @error('stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-dark" type="submit">Simpan</button>
                            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
