@extends('layouts.main')

@section('content')
    <h1 class="h3 mb-4">Data Permintaan Pengadaan barang</h1>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table_id" class="display">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pengajuan</th>
                                    <th>Status</th>
                                    <th>Detail</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permintaans as $permintaan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $permintaan->nama_pengadaan }}</td>
                                        <td>
                                            @if ($permintaan->status == 'pending')
                                                <span class="badge bg-warning text-dark">{{ $permintaan->status }}</span>
                                            @elseif ($permintaan->status == 'disetujui')
                                                <span class="badge bg-success">{{ $permintaan->status }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $permintaan->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="/permintaan/{{ $permintaan->id_pengadaan }}"
                                                class="btn btn-secondary d-inline mb-2"><i class="bi bi-eye-fill"></i></a>
                                        </td>

                                        @if (auth()->user()->roles === 'kepalabagianumum')
                                            <td>
                                                @if ($permintaan->approval_level === 'kepalabagianumum' && $permintaan->status === 'pending')
                                                    <!-- Tombol untuk kepala bagian umum -->
                                                    <form action="/permintaan/{{ $permintaan->id_pengadaan }}/setuju" method="POST"
                                                        class="d-inline">
                                                        @method('PUT')
                                                        @csrf
                                                        <button type="submit" class="btn btn-success mb-2">
                                                            <i class="bi bi-check-square"></i> Setuju
                                                        </button>
                                                    </form>
                                                    <form action="/permintaan/{{ $permintaan->id_pengadaan }}/tolak" method="POST"
                                                        class="d-inline">
                                                        @method('PUT')
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger mb-2">
                                                            <i class="bi bi-x-square"></i> Tolak
                                                        </button>
                                                    </form>
                                                @elseif($permintaan->kepalabagian_approved)
                                                    <span class="badge bg-success">Sudah Disetujui Bagian Umum</span>
                                                @endif
                                            </td>
                                        @elseif (auth()->user()->roles === 'purchase')
                                            <td>
                                                @if ($permintaan->approval_level === 'purchase' && $permintaan->status === 'pending')
                                                    <!-- Tombol untuk purchase -->
                                                    <form action="/permintaan/{{ $permintaan->id_pengadaan }}/setuju" method="POST"
                                                        class="d-inline">
                                                        @method('PUT')
                                                        @csrf
                                                        <button type="submit" class="btn btn-success mb-2">
                                                            <i class="bi bi-check-square"></i> Setuju
                                                        </button>
                                                    </form>
                                                    <form action="/permintaan/{{ $permintaan->id_pengadaan }}/tolak" method="POST"
                                                        class="d-inline">
                                                        @method('PUT')
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger mb-2">
                                                            <i class="bi bi-x-square"></i> Tolak
                                                        </button>
                                                    </form>
                                                @elseif($permintaan->approval_level === 'completed')
                                                    @if ($permintaan->kepalabagian_approved == 1)
                                                        <span class="badge bg-success">Sudah Disetujui Bagian Umum</span>
                                                    @elseif ($permintaan->kepalabagian_approved == 0)
                                                        <span class="badge bg-danger">tidak Disetujui Bagian Umum</span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary">
                                                        @if ($permintaan->approval_level === 'kepalabagianumum')
                                                            Menunggu Kepala Bagian Umum
                                                        @else
                                                            Menunggu Persetujuan
                                                        @endif
                                                    </span>
                                                @endif
                                            </td>
                                        @endif

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- @include('permintaan/edit') --}}

    <script>
        $(document).ready(function() {
            $('#table_id').DataTable();
        });
    </script>

    {{-- <script>
        $(document).ready(function(){
            $('.pengajuan-confirm, .tolak-confirm').click(function(event){
                event.preventDefault();
                var formId = $(this).attr('data-form');
                document.getElementById(formId).submit();
            });
        });
    </script> --}}




@endsection
