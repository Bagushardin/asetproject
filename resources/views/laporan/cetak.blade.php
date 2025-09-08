<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aset Politeknik CWE</title>
    <style>
        /* Base Styles */
        @page {
            size: A4 landscape;
            margin: 15mm 10mm;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.4;
            font-size: 10pt;
        }
        
        /* Header */
        .header {
            text-align: center;
            margin-bottom: 8mm;
            position: relative;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 5mm;
        }
        
        .header h1 {
            margin: 0;
            font-size: 14pt;
            color: #2c3e50;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .header h2 {
            margin: 5px 0 0;
            font-size: 12pt;
            color: #3498db;
            font-weight: 500;
        }
        
        .header p {
            margin: 3px 0;
            font-size: 9pt;
            color: #555;
        }
        
        .logo {
            position: absolute;
            left: 45mm;
            top: 0;
        }
        
        /* Filter Info */
        .filter-info {
            margin-bottom: 6mm;
            padding: 3mm;
            background-color: #f8f9fa;
            border-radius: 4px;
            font-size: 9pt;
            border-left: 4px solid #3498db;
        }
        
        .filter-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .filter-info td {
            padding: 1mm 2mm;
            vertical-align: top;
        }
        
        .filter-info .label {
            font-weight: 600;
            color: #555;
            width: 20%;
        }
        
        /* Table Styles */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2mm 0;
            font-size: 9pt;
            page-break-inside: auto;
        }
        
        .report-table thead {
            display: table-header-group;
        }
        
        .report-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        
        .report-table thead tr {
            background-color: #3498db;
            color: #fff;
        }
        
        .report-table th {
            padding: 2mm 3mm;
            text-align: center;
            font-weight: 600;
            border: 1px solid #2a7aaf;
        }
        
        .report-table td {
            padding: 2mm 3mm;
            border: 1px solid #e0e0e0;
        }
        
        .report-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        /* Footer */
        .footer {
            margin-top: 5mm;
            text-align: right;
            font-size: 8pt;
            color: #777;
            border-top: 1px solid #e0e0e0;
            padding-top: 2mm;
        }
        
        /* Utility Classes */
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .page-number:after {
            content: counter(page);
        }
        
        /* Avoid breaking inside rows */
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <img src="data:image/png;base64,{{ $logoInstansi }}" alt="Logo Instansi" style="width:80px" height="80px">
        </div>
        <h1>POLITEKNIK KELAPA SAWIT CITRA WIDYA EDUKASI</h1>
        <h2>LAPORAN INVENTARIS ASET</h2>
        <p>Jl. Gapura Jl. Rw. Banteng No.8, Cibuntu, Kec. Cibitung, Kabupaten Bekasi, Jawa Barat 17520</p>
    </div>
    
    <!-- Filter Information -->
    <div class="filter-info">
        <table>
            <tr>
                <td class="label">Lokasi</td>
                <td>: {{ $filter['lokasi'] }}</td>
                <td class="label">Periode</td>
                <td>: {{ $filter['periode'] }}</td>
            </tr>
            <tr>
                <td class="label">Kategori</td>
                <td>: {{ $filter['kategori'] }}</td>
                <td class="label">Total Aset</td>
                <td>: {{ count($laporans) }} item</td>
            </tr>
        </table>
    </div>
    
    <!-- Report Table -->
    <table class="report-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Kode Barang</th>
                <th width="23%">Nama Barang</th>
                <th width="15%">Tanggal Pembelian</th>
                <th width="15%">Kategori</th>
                <th width="15%">Lokasi</th>
                {{-- <th width="10%">Harga</th> --}}
                <th width="5%">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporans as $laporan)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $laporan->kode_barang }}</td>
                <td>{{ $laporan->nama }}</td>
                <td>{{ \Carbon\Carbon::parse($laporan->tanggal)->translatedFormat('d F Y') }}</td>
                <td>{{ $laporan->kategori->nama_kategori }}</td>
                <td>{{ $laporan->lokasi->nama_lokasi }}</td>
                {{-- <td class="text-right">Rp {{ number_format($laporan->harga, 0, ',', '.') }}</td> --}}
                <td class="text-center">{{ $laporan->quantity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Footer -->
    <div class="footer">
        Dicetak oleh: {{ auth()->user()->name }} | 
        {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} | Halaman <span class="page-number"></span>
    </div>
</body>
</html>