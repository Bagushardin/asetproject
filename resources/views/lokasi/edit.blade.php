@extends('layouts.main')

@section('content')
    <div class="row">
        <div class="col-md-10 mx-auto">
            <a class="btn btn-secondary float-end" href="/lokasi" role="button">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <h1 class="h3 mb-4">Edit Lokasi</h1>

            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <form action="/lokasi/{{ $lokasi->id_lokasi }}" method="POST" enctype="multipart/form-data">
                                @method('put')
                                @csrf

                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label for="kode_lokasi" class="form-label">Kode Lokasi</label>
                                        <input type="text"
                                            class="form-control text-uppercase @error('kode_lokasi') is-invalid @enderror"
                                            id="kode_lokasi" name="kode_lokasi" placeholder="G1-L1-R101" required
                                            value="{{ old('kode_lokasi', $lokasi->kode_lokasi) }}">
                                        <small class="text-muted">Contoh: G1-L1-R101</small>
                                        @error('kode_lokasi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label for="nama_lokasi" class="form-label">Nama Lokasi</label>
                                        <input type="text"
                                            class="form-control @error('nama_lokasi') is-invalid @enderror" id="nama_lokasi"
                                            name="nama_lokasi" placeholder="Ruang Direktur" required
                                            value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}">
                                        @error('nama_lokasi')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label for="gedung" class="form-label">Gedung</label>
                                        <input type="text" class="form-control @error('gedung') is-invalid @enderror"
                                            id="gedung" name="gedung" placeholder="Gedung A" required
                                            value="{{ old('gedung', $lokasi->gedung) }}">
                                        @error('gedung')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2">
                                        <label for="lantai" class="form-label">Lantai</label>
                                        <input type="text" class="form-control @error('lantai') is-invalid @enderror"
                                            id="lantai" name="lantai" placeholder="Lantai 1" required
                                            value="{{ old('lantai', $lokasi->lantai) }}">
                                        @error('lantai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label for="ruang" class="form-label">Ruang</label>
                                        <input type="text" class="form-control @error('ruang') is-invalid @enderror"
                                            id="ruang" name="ruang" placeholder="R.101" required
                                            value="{{ old('ruang', $lokasi->ruang) }}">
                                        @error('ruang')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2">
                                        <label for="jenis_ruang" class="form-label">Jenis Ruang</label>
                                        <select class="form-select @error('jenis_ruang') is-invalid @enderror"
                                            id="jenis_ruang" name="jenis_ruang" required>
                                            <option value="">Pilih Jenis</option>
                                            @foreach (['Kantor', 'Kelas', 'Lab', 'Gudang', 'Ruang Meeting', 'Lainnya'] as $jenis)
                                                <option value="{{ $jenis }}"
                                                    {{ old('jenis_ruang', $lokasi->jenis_ruang) == $jenis ? 'selected' : '' }}>
                                                    {{ $jenis }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('jenis_ruang')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi</label>
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3"
                                        required>{{ old('deskripsi', $lokasi->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary float-end">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
