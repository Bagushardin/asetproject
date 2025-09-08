@extends('layouts.main')

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Header dengan tombol kembali -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="/pengadaan" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
        <h1 class="h5 mb-0 text-primary">Edit Pengajuan Barang</h1>
    </div>

    <!-- Card Form Edit -->
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body p-4">
            <form action="/pengadaan/{{ $pengadaan->id }}" method="POST">
                @method('PUT')
                @csrf

                <!-- Informasi Dasar -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Pengajuan</label>
                        <input class="form-control form-control-sm" 
                               value="{{ $pengadaan->tanggal_pengajuan }}" 
                               disabled readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Saat Ini</label>
                        <input class="form-control form-control-sm" 
                               value="{{ ucfirst($status->status) }}" 
                               disabled readonly>
                    </div>
                </div>

                <!-- Nama dan Kuantitas -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Judul Pengajuan <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control form-control-sm @error('nama_pengadaan') is-invalid @enderror" 
                               name="nama_pengadaan" 
                               value="{{ old('nama_pengadaan', $pengadaan->nama_pengadaan) }}" 
                               required>
                        @error('nama_pengadaan')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control form-control-sm @error('quantity') is-invalid @enderror" 
                               name="quantity" 
                               min="1" 
                               value="{{ old('quantity', $pengadaan->quantity) }}" 
                               required>
                        @error('quantity')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Lokasi dan Kategori -->
                <div class="row mb-3">
                    {{-- <div class="col-md-6">
                        <label class="form-label small fw-semibold">Lokasi <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm @error('lokasi_id') is-invalid @enderror" 
                                name="lokasi_id" required>
                            <option value="">Pilih Lokasi</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" 
                                    {{ old('lokasi_id', $pengadaan->lokasi_id) == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_id')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div> --}}
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm @error('kategori_id') is-invalid @enderror" 
                                name="kategori_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategories as $kategori)
                                <option value="{{ $kategori->id }}" 
                                    {{ old('kategori_id', $pengadaan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Deskripsi Kebutuhan <span class="text-danger">*</span></label>
                    <textarea class="form-control form-control-sm @error('deskripsi') is-invalid @enderror" 
                              name="deskripsi" rows="3" required>{{ old('deskripsi', $pengadaan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Lampiran (jika ada) -->
                @if($pengadaan->lampiran)
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lampiran Saat Ini</label>
                    <div>
                        <a href="{{ asset('storage/'.$pengadaan->lampiran) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-file-earmark me-1"></i> Lihat Lampiran
                        </a>
                    </div>
                </div>
                @endif

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end border-top pt-3">
                    <button type="reset" class="btn btn-sm btn-outline-secondary me-2">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-control, .form-select, .btn {
        border-radius: 0.25rem;
    }
    .form-label {
        margin-bottom: 0.3rem;
    }
    .invalid-feedback {
        font-size: 0.75rem;
    }
</style>

<script>
    // Validasi real-time
    document.querySelectorAll('input, select, textarea').forEach(element => {
        element.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
            }
        });
    });
</script>
@endsection