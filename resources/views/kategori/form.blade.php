@extends('layouts.app')

@section('judul', $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 fw-bold mb-3">{{ $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>

                    <form method="POST"
                          action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}">
                        @csrf
                        @if ($kategori->exists)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Kategori</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}"
                                   class="form-control @error('nama') is-invalid @enderror" maxlength="50" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      maxlength="255">{{ old('keterangan', $kategori->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-dark" type="submit">Simpan</button>
                            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
