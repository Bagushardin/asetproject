<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Label Lokasi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 15px;
            background-color: #f9fafb;
            color: #333;
        }

        .label-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 25px;
            border: 1px solid #e1e4e8;
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eaecef;
        }

        .logo {
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0 0 8px 0;
            font-size: 20px;
            color: #2c3e50;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .header h1 {
            margin: 0 0 12px 0;
            font-size: 28px;
            color: #3498db;
            font-weight: 700;
        }

        .header p {
            margin: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }

        .content {
            display: flex;
            gap: 25px;
            margin-bottom: 20px;
        }

        .qr-code {
            flex: 1;
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .qr-code img {
            width: 180px;
            height: 180px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .qr-code p {
            margin-top: 12px;
            font-size: 13px;
            color: #6c757d;
        }

        .info {
            flex: 2;
            padding: 5px 0;
        }

        .info h3 {
            margin-top: 0;
            margin-bottom: 15px;
            color: #2c3e50;
            font-size: 18px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3498db;
            display: inline-block;
        }

        .info p {
            margin: 8px 0;
            font-size: 14px;
        }

        .info p strong {
            color: #2c3e50;
            min-width: 140px;
            display: inline-block;
        }

        .summary-box {
            background: #e8f4fc;
            padding: 15px;
            border-radius: 8px;
            margin: 18px 0;
            border-left: 4px solid #3498db;
        }

        .summary-box p {
            margin: 8px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 13px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        table thead {
            background-color: #3498db;
            color: white;
        }

        th, td {
            padding: 10px 12px;
            text-align: left;
            border: 1px solid #dee2e6;
        }

        th {
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e9ecef;
        }

        .update-info {
            font-size: 13px;
            margin-top: 20px;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 6px;
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eaecef;
            font-size: 13px;
            color: #6c757d;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }
            
            .label-container {
                box-shadow: none;
                border: 1px solid #ccc;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="label-container">
        <div class="header">
            <div class="logo">
                <img src="data:image/png;base64,{{ $logoInstansi }}" alt="Logo Instansi" style="width:90px; height:90px;">
            </div>
            <h2>INVENTARIS RUANGAN</h2>
            <h1>{{ $lokasi->nama_lokasi }}</h1>
            <p>Gedung: {{ $lokasi->gedung }} | Lantai: {{ $lokasi->lantai }} | Ruang: {{ $lokasi->ruang }}</p>
        </div>

        <div class="content">
            <div class="qr-code">
                <img src="{{ public_path($qrCodePath) }}" alt="QR Code">
                <p>Scan untuk detail inventaris</p>
            </div>

            <div class="info">
                <h3>Informasi Lokasi</h3>
                <p><strong>Kode Lokasi:</strong> {{ $lokasi->kode_lokasi }}</p>
                <p><strong>Nama Lokasi:</strong> {{ $lokasi->nama_lokasi }}</p>
                <p><strong>Jenis Ruang:</strong> {{ $lokasi->jenis_ruang }}</p>
                <p><strong>Penanggung Jawab:</strong> {{ auth()->user()->name ?? '-' }}</p>

                @php
                    $totalAset = count($barangs);
                    $totalNilai = $barangs->sum(function ($barang) {
                        return $barang->quantity * $barang->harga;
                    });
                @endphp

                <div class="summary-box">
                    <p><strong>Total Aset:</strong> {{ $totalAset }} item</p>
                    <p><strong>Total Nilai Aset:</strong> Rp {{ number_format($totalNilai, 2, ',', '.') }}</p>
                </div>

                <h3>Daftar Aset</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($barangs as $barang)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $barang->kode_barang }}</td>
                                <td>{{ $barang->nama }}</td>
                                <td>{{ $barang->quantity }} {{ $barang->satuan->nama }}</td>
                                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="update-info">
                    <strong>Update Terakhir:</strong> {{ now()->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Dicetak oleh: {{ auth()->user()->name }} | {{ config('app.name') }}</p>
        </div>
    </div>
</body>
</html>