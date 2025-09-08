@extends('layouts.main')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between ">
            @if (auth()->user()->roles === 'staff')
                <h1 class="h3 mb-0 text-gray-800">Laporan Barang </h1>
                <div class="gap-1 align-items-center mb-4">
                    <a href="{{ route('cetak', request()->all()) }}" target="_blank" class="btn btn-primary shadow-sm">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </a>
                </div>
            @else
                <h1 class="h3 mb-0 text-gray-800">Laporan Barang</h1>
            @endif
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
                <form action="/laporan" method="GET">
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

                        <!-- Filter Bulan/Tahun -->
                        <div class="col-md-2">
                            <label for="bulan" class="form-label small text-muted">Bulan</label>
                            <select class="form-select form-select-sm" name="bulan" id="bulan">
                                <option value="">Pilih Bulan</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="tahun" class="form-label small text-muted">Tahun</label>
                            <select class="form-select form-select-sm" name="tahun" id="tahun">
                                <option value="">Pilih Tahun</option>
                                @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                    <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <!-- Filter Lokasi (hidden untuk staff) -->
                        @if(auth()->user()->roles != 'staff')
                        <div class="col-md-2">
                            <label for="lokasi_id" class="form-label small text-muted">Lokasi</label>
                            <select class="form-select form-select-sm" name="lokasi_id" id="lokasi_id">
                                <option value="">Semua Lokasi</option>
                                @foreach ($lokasis as $lokasi)
                                    <option value="{{ $lokasi->id_lokasi }}" 
                                        {{ request('lokasi_id') == $lokasi->id_lokasi ? 'selected' : '' }}>
                                        {{ $lokasi->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <!-- Filter Kategori -->
                        <div class="col-md-2">
                            <label for="kategori_id" class="form-label small text-muted">Kategori</label>
                            <select class="form-select form-select-sm" name="kategori_id" id="kategori_id">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id_kategori }}" 
                                        {{ request('kategori_id') == $kategori->id_kategori ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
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
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Jenis Aset</th>
                                <th>Lokasi</th>
                                <th width="15%">Tanggal Upload</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporans as $laporan)
                                <tr>
                                    <td>{{ ($laporans->currentPage() - 1) * $laporans->perPage() + $loop->iteration }}</td>
                                    <td>{{ $laporan->kode_barang }}</td>
                                    <td>{{ $laporan->nama }}</td>
                                    <td>{{ $laporan->kategori->nama_kategori }}</td>
                                    <td>{{ $laporan->quantity }}</td>
                                    <td>{{ $laporan->satuan->nama }}</td>
                                    <td>{{ $laporan->lokasi->nama_lokasi }}</td>
                                    <td>{{ $laporan->tanggal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Links -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="small text-muted">
                        Menampilkan {{ $laporans->firstItem() }} hingga {{ $laporans->lastItem() }} dari {{ $laporans->total() }} entri
                    </div>
                    <nav>
                        <ul class="pagination mb-0">
                            <!-- Previous Page Link -->
                            @if ($laporans->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $laporans->previousPageUrl() }}" rel="prev">Previous</a>
                                </li>
                            @endif

                            <!-- Pagination Elements -->
                            @foreach ($laporans->getUrlRange(1, $laporans->lastPage()) as $page => $url)
                                @if ($page == $laporans->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach

                            <!-- Next Page Link -->
                            @if ($laporans->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $laporans->nextPageUrl() }}" rel="next">Next</a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">Next</span>
                                </li>
                            @endif
                        </ul>
                    </nav>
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
        
        /* Style untuk pagination */
        .pagination {
            margin-bottom: 0;
        }
        
        .page-link {
            padding: 0.375rem 0.75rem;
            color: #007bff;
            border: 1px solid #dee2e6;
        }
        
        .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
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
                const bulan = $('#bulan').val();
                const tahun = $('#tahun').val();

                // Validasi pilihan filter tanggal
                if (specificDate && (startDate || endDate || bulan || tahun)) {
                    Swal.fire('Peringatan',
                        'Harap pilih hanya satu jenis filter tanggal (spesifik/range/bulan-tahun)',
                        'warning');
                    e.preventDefault();
                    return false;
                }

                if ((bulan && !tahun) || (!bulan && tahun)) {
                    Swal.fire('Peringatan',
                        'Harap pilih bulan dan tahun secara lengkap',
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

                // Konfirmasi jika tidak ada filter
                if (!specificDate && !startDate && !endDate && !bulan && !tahun && 
                    !$('#lokasi_id').val() && !$('#kategori_id').val()) {
                    if (!confirm('Anda akan melihat semua data. Lanjutkan?')) {
                        e.preventDefault();
                        return false;
                    }
                }
            });

            // Toggle input yang tidak relevan
            $('#specific_date').change(function() {
                if ($(this).val()) {
                    $('#start_date, #end_date, #bulan, #tahun').val('').prop('disabled', true);
                } else {
                    $('#start_date, #end_date, #bulan, #tahun').prop('disabled', false);
                }
            });

            $('#start_date, #end_date').change(function() {
                if ($(this).val()) {
                    $('#specific_date, #bulan, #tahun').val('').prop('disabled', true);
                } else {
                    $('#specific_date, #bulan, #tahun').prop('disabled', false);
                }
            });

            $('#bulan, #tahun').change(function() {
                if ($('#bulan').val() || $('#tahun').val()) {
                    $('#specific_date, #start_date, #end_date').val('').prop('disabled', true);
                } else {
                    $('#specific_date, #start_date, #end_date').prop('disabled', false);
                }
            });

            // Inisialisasi state awal
            if ($('#specific_date').val()) {
                $('#start_date, #end_date, #bulan, #tahun').prop('disabled', true);
            } else if ($('#start_date').val() || $('#end_date').val()) {
                $('#specific_date, #bulan, #tahun').prop('disabled', true);
            } else if ($('#bulan').val() || $('#tahun').val()) {
                $('#specific_date, #start_date, #end_date').prop('disabled', true);
            }
            $('#dataTable').DataTable({
                paging: false, 
                searching: true, 
                info: false, 
                ordering: true, 
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari...",
                    paginate: {
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                },
                columnDefs: [
                    { orderable: false, targets: [0] },
                    { type: 'date-eu', targets: 5 } // Format tanggal untuk sorting
                ],
                initComplete: function() {
                    $('.dataTables_filter input').addClass('form-control form-control-sm');
                    $('.dataTables_filter input').css('width', '300px');
                }
            });
        });
    </script>
@endsection