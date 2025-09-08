@extends('layouts.main')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        @if (auth()->user()->roles === 'staff')
            <h1 class="h3 mb-0">Data Barang </h1>
            <a class="btn btn-primary"  href="/barang/create" role="button">
            <i class="bi bi-collection"></i> Tambah Barang
        </a>
        @else
            <h1 class="h3 mb-0">Data Barang</h1>
        @endif
    </div>

    <div class="row mb-3">
        <div class="col-md-2">
            <select id="filterKategori" class="form-select filter-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->nama_kategori }}">{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select id="filterLokasi" class="form-select filter-select">
                <option value="">Semua Lokasi</option>
                @foreach ($lokasis as $lokasi)
                    <option value="{{ $lokasi->nama_lokasi }}">{{ $lokasi->nama_lokasi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select id="filterGedung" class="form-select filter-select">
                <option value="">Semua Gedung</option>
                @foreach ($gedungs as $gedung)
                    <option value="{{ $gedung }}">{{ $gedung }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select id="filterLantai" class="form-select filter-select">
                <option value="">Semua Lantai</option>
                @foreach ($lantais as $lantai)
                    <option value="{{ $lantai }}">{{ $lantai }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table_id" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Lokasi</th>
                                    <th>Gedung</th>
                                    <th>Lantai</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($barangs as $barang)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img src="{{ asset($barang->gambar) }}" 
                                                 alt="gambar barang" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 80px; height: auto;">
                                        </td>
                                        <td>{{ $barang->kode_barang }}</td>
                                        <td>{{ $barang->nama }}</td>
                                        <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                        <td>{{ $barang->quantity }}</td>
                                        <td>{{ $barang->lokasi->nama_lokasi ?? '-' }}</td>
                                        <td>{{ $barang->lokasi->gedung ?? '-' }}</td>
                                        <td>{{ $barang->lokasi->lantai ?? '-' }}</td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="/barang/{{ $barang->id_barang }}" class="btn btn-success btn-sm">
                                                    <i class="bi bi-eye-fill"></i>
                                                </a>
                                                <a href="/barang/{{ $barang->id_barang }}/edit" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>
                                                <form id="form-{{ $barang->id_barang }}" action="/barang/{{ $barang->id_barang }}" method="POST" class="d-inline">
                                                    @method('delete')
                                                    @csrf
                                                    <button type="button" class="btn btn-danger btn-sm swal-confirm" data-form="form-{{ $barang->id_barang }}">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var table = $('#table_id').DataTable({
                responsive: true,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 2 },
                    { responsivePriority: 3, targets: 3 },
                    { responsivePriority: 4, targets: -1 }
                ]
            });
            
            // Filter Kategori (kolom 4)
            $('#filterKategori').on('change', function() {
                table.column(4).search(this.value).draw();
            });
            
            // Filter Lokasi (kolom 6)
            $('#filterLokasi').on('change', function() {
                table.column(6).search(this.value).draw();
            });
            
            // Filter Gedung (kolom 7)
            $('#filterGedung').on('change', function() {
                table.column(7).search(this.value).draw();
            });
            
            // Filter Lantai (kolom 8)
            $('#filterLantai').on('change', function() {
                table.column(8).search(this.value).draw();
            });
        });
    </script>
@endsection       