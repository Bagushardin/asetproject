@extends('layouts.main')

@section('content')
    @if(auth()->user()->roles === 'staff')
        <h1 class="h3 mb-4">Label Ruangan </h1>
    @else
        <h1 class="h3 mb-4">Label Ruangan</h1>
    @endif
    
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    @foreach($lokasis as $lokasi)
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $lokasi->nama_lokasi }}</h5>
                            <a href="{{ route('label.ruangan.cetak', $lokasi->id_lokasi) }}" target="_blank" class="btn btn-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Cetak Label
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <p><strong>Kode:</strong> {{ $lokasi->kode_lokasi }}</p>
                                    <p><strong>Gedung:</strong> {{ $lokasi->gedung }}</p>
                                    <p><strong>Lantai:</strong> {{ $lokasi->lantai }}</p>
                                </div>
                                <div class="col-md-8">
                                    <h6>Daftar Barang:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode Barang</th>
                                                    <th>Nama Barang</th>
                                                    <th>Jumlah</th>
                                                    <th>Aset</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($lokasi->barangs as $barang)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $barang->kode_barang }}</td>
                                                    <td>{{ $barang->nama }}</td>
                                                    <td>{{ $barang->quantity }} </td>
                                                    <td>{{ $barang->satuan->nama }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection