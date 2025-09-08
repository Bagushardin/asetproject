<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengadaan Barang</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            font-size: 13px; 
            color: #2c3e50; 
            margin: 30px; 
            background-color: #fff;
            line-height: 1.5;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eaecef;
        }
        
        .logo {
            margin-bottom: 10px;
        }
        
        .instansi {
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        
        .alamat {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 0;
        }
        
        h2 {
            text-align: center;
            margin: 25px 0 5px 0;
            font-size: 18px;
            font-weight: 600;
            color: #3498db;
        }
        
        .periode {
            text-align: center;
            margin-bottom: 25px;
            font-size: 13px;
            color: #6c757d;
            font-style: italic;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        th, td {
            padding: 10px 12px;
            text-align: left;
            border: 1px solid #dee2e6;
        }
        
        th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
            text-align: center;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e9ecef;
        }
        
        .container-ttd {
            display: flex;
            justify-content: flex-end;
            margin-top: 40px;
        }
        
        .ttd-box {
            width: 250px;
            text-align: center;
        }
        
        .ttd-space {
            height: 70px;
            margin-bottom: 5px;
        }
        
        .ttd-nama {
            font-weight: bold;
            margin-top: 0;
            margin-bottom: 2px;
        }
        
        .ttd-jabatan {
            font-size: 12px;
            color: #6c757d;
            margin-top: 0;
        }
        
        .date-info {
            margin-bottom: 15px;
            font-size: 12px;
        }
        
        .description-cell {
            max-width: 200px;
            word-wrap: break-word;
        }
        
        @media print {
            body {
                margin: 20px;
            }
            
            table {
                page-break-inside: auto;
            }
            
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="data:image/png;base64,{{ $logoInstansi }}" alt="Logo Instansi" style="width:100px; height:100px;">
        </div>
        <div class="instansi">POLITEKNIK KELAPA SAWIT CITRA WIDYA EDUKASI</div>
        <div class="alamat">Jl. Gapura Jl. Rw. Banteng No.8, Cibuntu, Kec. Cibitung, Kabupaten Bekasi, Jawa Barat 17520</div>
    </div>

    <h2>LAPORAN PENGADAAN BARANG</h2>
    
    @if($mulai && $selesai)
        <div class="periode">Periode: {{ \Carbon\Carbon::parse($mulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($selesai)->translatedFormat('d F Y') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Pengadaan</th>
                <th width="15%">Kategori</th>
                <th width="10%">Jumlah</th>
                <th width="12%">Tanggal</th>
                {{-- <th width="10%">Status</th> --}}
                <th width="28%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengadaans as $i => $pengadaan)
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td>{{ $pengadaan->nama_pengadaan }}</td>
                    <td>{{ $pengadaan->kategori->nama_kategori ?? '-' }}</td>
                    <td style="text-align: center;">{{ $pengadaan->quantity }}</td>
                    <td>{{ \Carbon\Carbon::parse($pengadaan->created_at)->translatedFormat('d F Y') }}</td>
                    {{-- <td style="text-align: center;">
                        <span style="display: inline-block; padding: 3px 8px; border-radius: 3px; font-size: 11px; 
                            @if($pengadaan->status == 'selesai') 
                                background-color: #d4edda; color: #155724; 
                            @elseif($pengadaan->status == 'proses') 
                                background-color: #fff3cd; color: #856404; 
                            @elseif($pengadaan->status == 'dibatalkan') 
                                background-color: #f8d7da; color: #721c24; 
                            @else 
                                background-color: #e2e3e5; color: #383d41; 
                            @endif">
                            {{ ucfirst($pengadaan->status) }}
                        </span>
                    </td> --}}
                    <td class="description-cell">{{ strip_tags($pengadaan->deskripsi) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="container-ttd">
        <div class="ttd-box">
            <div class="date-info">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
            <div class="ttd-jabatan">Mengetahui,<br>Kepala Bagian Umum</div>
            <div class="ttd-space"></div>
            <div class="ttd-nama">Kepala Bagian Umum</div>
            <div class="ttd-jabatan">NIP. 1234567890</div>
        </div>
    </div>
</body>
</html>