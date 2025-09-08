<!DOCTYPE html>
<html>
<head>
    <title>Label Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
        }
        
        .label-container {
            border: 1px solid #ddd;
            padding: 15px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .label-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .label-table th {
            background-color: #f5f5f5;
            text-align: left;
            padding: 8px;
            width: 30%;
            border: 1px solid #ddd;
        }
        
        .label-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        
        .qrcode {
            text-align: center;
            padding: 10px;
        }
        
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="label-container">
        <!-- Header Instansi -->
        <div class="header">
            <div class="logo">
				<img src="data:image/png;base64,{{ $logoInstansi }}" alt="Logo Instansi" style="width:100px" height="100px">
			</div>
            <h1>POLTEK CWE</h1>
            <p>Kecamatan Cibitung, Kode Pos: 17520</p>
            <p>Telp:  +6285213835168 | Email: info@cwe.ac.id</p>
        </div>
        
        <hr>
        
        <!-- Konten Label -->
        <table class="label-table">
            <tr>
                <th>Kode Barang</th>
                <td>{{ $barang->kode_barang }}</td>
                <td rowspan="4" class="qrcode">
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code" style="width: 120px; height: 120px;">
                </td>
            </tr>
            <tr>
                <th>Nama Barang</th>
                <td>{{ $barang->nama }}</td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $barang->lokasi->nama_lokasi }}</td>
            </tr>
            <tr>
                <th>Tanggal Penambahan</th>
                <td>{{ \Carbon\Carbon::parse($barang->tanggal)->format('d F Y') }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td colspan="2">{{ $barang->kategori->nama_kategori }}</td>
            </tr>
        </table>
        
        <!-- Footer -->
        <div class="footer">
            <p>Dicetak oleh: {{ auth()->user()->name }} | {{ date('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>