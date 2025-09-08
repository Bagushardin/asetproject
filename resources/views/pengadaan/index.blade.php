@extends('layouts.main')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between ">
            <h1 class="h3 mb-0 text-gray-800">Pengajuan Pengadaan Barang</h1>
            <div class=" gap-1 align-items-center mb-4">
                <a href="/pengadaan/create" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Pengajuan
                </a>
                <a href="{{ route('pengadaan.cetak', request()->all()) }}" target="_blank" class="btn btn-primary shadow-sm">
                    <i class="bi bi-printer"></i>Cetak Pengadaan
                </a>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Filter Data</h6>
                <button class="btn btn-link text-primary p-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#filterCollapse" aria-expanded="true" aria-controls="filterCollapse">
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <div class="card-body collapse show" id="filterCollapse">
                <form action="/pengadaan" method="GET">
                    <div class="row g-3">
                        <!-- Date Filters -->
                        <div class="col-md-3">
                            <label for="specific_date" class="form-label small text-muted">Tanggal Spesifik</label>
                            <input type="date" class="form-control form-control-sm" id="specific_date"
                                name="specific_date" value="{{ request('specific_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Range Tanggal</label>
                            <div class="input-group input-group-sm">
                                <input type="date" class="form-control" id="start_date" name="start_date"
                                    value="{{ request('start_date') }}" placeholder="Dari">
                                <span class="input-group-text">s/d</span>
                                <input type="date" class="form-control" id="end_date" name="end_date"
                                    value="{{ request('end_date') }}" placeholder="Sampai">
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div class="col-md-3">
                            <label for="kategori" class="form-label small text-muted">Kategori</label>
                            <select class="form-select form-select-sm" id="kategori" name="kategori">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategories as $kategori)
                                    <option value="{{ $kategori->id_kategori }}"
                                        {{ request('kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div class="col-md-2">
                            <label for="status" class="form-label small text-muted">Status</label>
                            <select class="form-select form-select-sm" id="status" name="status">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui
                                </option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak
                                </option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-md-12 d-flex justify-content-end gap-2 mt-2">
                            <button type="reset" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-funnel me-1"></i>Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Pengajuan</th>
                                <th>Kategori</th>
                                <th width="15%">Tanggal</th>
                                <th width="12%">Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengadaans as $pengadaan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="/pengadaan/{{ $pengadaan->id_pengadaan }}" class="text-decoration-none">
                                            {{ Str::limit($pengadaan->nama_pengadaan, 40) }}
                                        </a>
                                    </td>
                                    <td>{{ $pengadaan->kategori->nama_kategori }}</td>
                                    <td>{{ $pengadaan->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($pengadaan->status == 'pending')
                                            <span
                                                class="badge bg-warning bg-opacity-50 text-warning-dark w-100">Pending</span>
                                        @elseif ($pengadaan->status == 'disetujui')
                                            <span class="badge bg-success bg-opacity-25 text-success w-100">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-25 text-danger w-100">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="d-flex gap-1">
                                        <a href="/pengadaan/{{ $pengadaan->id_pengadaan }}" class="btn btn-success mb-2"><i
                                                class="bi bi-eye-fill"></i></a>
                                        <a href="/pengadaan/{{ $pengadaan->id_pengadaan }}/edit" class="btn btn-warning  mb-2"><i
                                                class="bi bi-pencil-fill"></i></a>
                                        <form id="{{ $pengadaan->id_pengadaan }}" action="/pengadaan/{{ $pengadaan->id_pengadaan }}"
                                            method="POST" class="d-inline">
                                            @method('delete')
                                            @csrf
                                            <div class="btn btn-danger mb-2 swal-confirm" data-form="{{ $pengadaan->id_pengadaan }}">
                                                <i class="bi bi-trash-fill"></i>
                                            </div>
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

    <style>
        .card-header {
            padding: 0.75rem 1.25rem;
        }

        .table th,
        .table td {
            padding: 0.5rem 0.75rem;
            vertical-align: middle;
        }

        .badge {
            padding: 1em 0.5em;
            font-weight: 500;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Date filter validation
            $('form').submit(function(e) {
                const startDate = $('#start_date').val();
                const endDate = $('#end_date').val();
                const specificDate = $('#specific_date').val();

                if (specificDate && (startDate || endDate)) {
                    Swal.fire('Peringatan',
                        'Harap pilih antara range tanggal ATAU tanggal spesifik, tidak keduanya',
                        'warning');
                    e.preventDefault();
                    return false;
                }

                if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
                    Swal.fire('Peringatan', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir',
                        'warning');
                    e.preventDefault();
                    return false;
                }
            });

            // Toggle date inputs
            $('#specific_date').change(function() {
                if ($(this).val()) {
                    $('#start_date, #end_date').val('').prop('disabled', true);
                } else {
                    $('#start_date, #end_date').prop('disabled', false);
                }
            });

            $('#start_date, #end_date').change(function() {
                if ($(this).val()) {
                    $('#specific_date').val('').prop('disabled', true);
                } else {
                    $('#specific_date').prop('disabled', false);
                }
            });

            // Initialize DataTable
            $('#dataTable').DataTable({
                dom: '<"top"f>rt<"bottom"ip><"clear">',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari...",
                    paginate: {
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                },
                columnDefs: [{
                    orderable: false,
                    targets: [4]
                }],
                initComplete: function() {
                    $('.dataTables_filter input').addClass('form-control form-control-sm');
                }
            });
        });
    </script>
@endsection
