@extends('layouts.main')

@section('content')
<div class="container py-3">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="/pengadaan" class="btn btn-sm btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h5 mb-0">Buat Pengajuan Baru</h1>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg border p-4">
        <form action="/pengadaan" method="POST">
            @csrf

              <div class="mb-3">
    <label for="tanggal_pengajuan" class="form-label">Tanggal Pengajuan</label>
    <input type="date" class="form-control @error('tanggal_pengajuan') is-invalid @enderror" 
           id="tanggal_pengajuan" name="tanggal_pengajuan" 
           value="{{ old('tanggal_pengajuan', now()->format('Y-m-d')) }}">
    @error('tanggal_pengajuan')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
    <small class="text-muted">Pilih tanggal pengajuan</small>
</div>
            <!-- Row 1: Judul Pengajuan -->
            <div class="row mb-3">
                <div class="col">
                    <label class="form-label small text-muted">Judul Pengajuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm @error('nama_pengadaan') is-invalid @enderror" 
                           name="nama_pengadaan" value="{{ old('nama_pengadaan') }}" required>
                    @error('nama_pengadaan')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 2: Kategori dan Jumlah -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label small text-muted">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select form-select-sm @error('kategori_id') is-invalid @enderror" 
                            name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategories as $kategori)
                            <option value="{{ $kategori->id_kategori }}" {{ old('kategori_id') == $kategori->id_kategori ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted">Jumlah <span class="text-danger">*</span></label>
                    <input type="number" class="form-control form-control-sm @error('quantity') is-invalid @enderror" 
                           name="quantity" min="1" value="{{ old('quantity', 1) }}" required>
                    @error('quantity')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Row 3: Lokasi -->
            {{-- <div class="row mb-3">
                <div class="col">
                    <label class="form-label small text-muted">Lokasi <span class="text-danger">*</span></label>
                    <select class="form-select form-select-sm @error('lokasi_id') is-invalid @enderror" 
                            name="lokasi_id" required>
                        <option value="">Pilih Lokasi</option>
                        @foreach ($lokasis as $lokasi)
                            <option value="{{ $lokasi->id }}" {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                    @error('lokasi_id')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>
            </div> --}}

            <!-- Row 4: Deskripsi -->
             <div class=" row mb-4">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" name="deskripsi" id="text" cols="30" rows="10">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

            <!-- Row 5: Actions -->
            <div class="row">
                <div class="col">
                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x me-1"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-check me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }
    .rounded-lg {
        border-radius: 0.5rem;
    }
    .form-control, .form-select {
        font-size: 0.875rem;
        border-radius: 0.25rem;
    }
    .invalid-feedback {
        font-size: 0.75rem;
    }
</style>
@endsection