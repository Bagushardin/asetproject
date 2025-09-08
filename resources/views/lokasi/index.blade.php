@extends('layouts.main')

@section('content')
    <div class="row mb-3">
        <div class="col-md-6">
            <h1 class="h3 mb-0">Data Lokasi</h1>
        </div>
        <div class="col-md-6 text-end">
            <a class="btn btn-primary" href="/lokasi/create" role="button">
                <i class="bi bi-geo-alt"></i> Tambah Lokasi
            </a>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Filter Gedung" id="filter-gedung" value="">
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Filter Lantai" id="filter-lantai" value="">
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Filter Ruang" id="filter-ruang" value="">
        </div>
        <div class="col-md-3">
            <button type="button" class="btn btn-secondary" id="reset-filter">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="lokasi-table" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Lokasi</th>
                                    <th>Gedung</th>
                                    <th>Lantai</th>
                                    <th>Ruang</th>
                                    <th>Jenis</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lokasis as $lokasi)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $lokasi->kode_lokasi }}</td>
                                        <td>{{ $lokasi->nama_lokasi }}</td>
                                        <td>{{ $lokasi->gedung }}</td>
                                        <td>{{ $lokasi->lantai }}</td>
                                        <td>{{ $lokasi->ruang }}</td>
                                        <td>{{ $lokasi->jenis_ruang }}</td>
                                        <td>
                                            <a href="/lokasi/{{ $lokasi->id_lokasi }}/edit" class="btn btn-sm btn-warning mb-1"
                                                title="Edit">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            {{-- <a href="/lokasi/{{ $lokasi->id }}"
                                                class="btn btn-sm btn-danger mb-1 delete-confirm" title="Hapus"
                                                data-id="{{ $lokasi->id }}" data-name="{{ $lokasi->nama_lokasi }}">
                                                <i class="bi bi-trash-fill"></i>
                                            </a> --}}
                                            <form action="/lokasi/{{ $lokasi->id_lokasi }}" method="POST" class="d-inline" >
                                                @method('delete')
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger mb-1 " title="Hapus">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
        var table = $('#lokasi-table').DataTable({
            responsive: true,
            dom: '<"top"f>rt<"bottom"lip><"clear">',
            initComplete: function() {
                // Add filtering functionality
                $('#filter-gedung').on('keyup', function() {
                    table.column(3).search(this.value).draw();
                });

                $('#filter-lantai').on('keyup', function() {
                    table.column(4).search(this.value).draw();
                });

                $('#filter-ruang').on('keyup', function() {
                    table.column(5).search(this.value).draw();
                });

                $('#reset-filter').on('click', function() {
                    $('#filter-gedung, #filter-lantai, #filter-ruang').val('');
                    table.search('').columns().search('').draw();
                });
            }
        });
        });

        
    </script>
@endpush
