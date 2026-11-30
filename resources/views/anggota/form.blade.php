@extends('layouts.app')

@section('judul', $anggota->exists ? 'Ubah Anggota' : 'Tambah Anggota')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 fw-bold mb-3">{{ $anggota->exists ? 'Ubah Anggota' : 'Tambah Anggota' }}</h1>

                    <form method="POST"
                          action="{{ $anggota->exists ? route('anggota.update', $anggota) : route('anggota.store') }}">
                        @csrf
                        @if ($anggota->exists)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $anggota->nama) }}"
                                   class="form-control @error('nama') is-invalid @enderror" maxlength="100" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $anggota->email) }}"
                                       class="form-control @error('email') is-invalid @enderror" maxlength="100" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" id="telepon" name="telepon"
                                       value="{{ old('telepon', $anggota->telepon) }}"
                                       class="form-control @error('telepon') is-invalid @enderror"
                                       placeholder="10 sampai 15 angka" maxlength="15" required>
                                @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      maxlength="255" required>{{ old('alamat', $anggota->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-dark" type="submit">Simpan</button>
                            <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
