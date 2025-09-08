<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\PDF;
use Endroid\QrCode\QrCode;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\Writer\PngWriter;


class LabelController extends Controller
{
    public function index()
    {
        $userLogin = auth()->user()->roles;

        if($userLogin == 'staff'){
            // $barangs = Barang::where('user_id', auth()->user()->id)->get();
            $barangs = Barang::all();
        } else {
            $barangs = Barang::all();
        }

        return view('/label.index', [
            'users'     => Auth::user(),
            'lokasis'   => Lokasi::all()->sortBy('nama_lokasi'),
            'barangs'   => $barangs
        ]);
    }

    public function labelRuangan(){

        $userLogin = auth()->user()->roles;

        if($userLogin == 'staff'){
            $barangs = Barang::all();
            // $barangs = Barang::where('user_id', auth()->user()->id_user)->get();
        } else {
            $barangs = Barang::all();
        }

        return view('/label.ruangan', [
            'users'     => Auth::user(),
            'lokasis'   => Lokasi::all(),
            'barangs'   => $barangs
        ]);
    }


// public function cetakLabelRuangan($lokasi_id)
// {
//     $lokasi = Lokasi::with(['barangs.satuan', 'barangs.kategori'])->findOrFail($lokasi_id);

//     // Format konten QR Code yang rapih
//     $qrContent = "=== INFORMASI RUANGAN ===\n";
//     $qrContent .= "Nama: {$lokasi->nama_lokasi}\n";
//     $qrContent .= "Kode: {$lokasi->kode_lokasi}\n";
//     $qrContent .= "Gedung: {$lokasi->gedung}, Lantai: {$lokasi->lantai}\n";
//     $qrContent .= "Ruang: {$lokasi->ruang}\n";
//     $qrContent .= "Penanggung Jawab: ".($lokasi->user->name ?? '-')."\n\n";

//     $qrContent .= "=== DAFTAR ASET ===\n";
//     foreach ($lokasi->barangs as $index => $barang) {
//         $qrContent .= "\n".($index+1).". {$barang->nama}\n";
//         $qrContent .= "   - Kode: {$barang->kode_barang}\n";
//         $qrContent .= "   - Jumlah: {$barang->quantity} {$barang->satuan->nama}\n";
//         $qrContent .= "   - Kategori: {$barang->kategori->nama_kategori}\n";
//         $qrContent .= "   - Deskripsi: {$barang->deskripsi}\n";
//     }

//     // $qrContent .= "\n=== TOTAL ===\n";
//     // $qrContent .= "Jumlah Aset: ".count($lokasi->barangs)." item\n";
//     // $totalNilai = $lokasi->barangs->sum(function($b) { return $b->quantity * $b->harga; });
//     // $qrContent .= "Total Nilai: Rp ".number_format($totalNilai, 2, ',', '.')."\n\n";
//     // $qrContent .= "Update terakhir: ".now()->format('d/m/Y H:i');

//     // Generate & simpan QR Code hanya jika file belum ada
//     $qrDir = public_path('qrcode-ruangan');
//     if (!file_exists($qrDir)) {
//         mkdir($qrDir, 0777, true);
//     }
//     $qrFile = $qrDir . '/' . $lokasi->kode_lokasi . '.png';
//     if (!file_exists($qrFile)) {
//         $qrCode = new QrCode($qrContent);
//         $writer = new PngWriter();
//         $result = $writer->write($qrCode);
//         $qrImage = $result->getString();
//         file_put_contents($qrFile, $qrImage);
//     }

//             $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
//         $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

//     $pdf = PDF::loadView('label.cetak-ruangan', [
//         'lokasi' => $lokasi,
//         'barangs' => $lokasi->barangs,
//         'qrCodePath' => 'qrcode-ruangan/' . $lokasi->kode_lokasi . '.png',
//         'logoInstansi' => $logoInstansi
//     ]);

//     // Hapus file QR Code setelah digunakan
//     register_shutdown_function(function() use ($qrFile) {
//         if (file_exists($qrFile)) {
//             unlink($qrFile);
//         }
//     });

//     return $pdf->stream('label-ruangan-'.$lokasi->kode_lokasi.'.pdf');
// }


// public function cetakLabelRuangan($lokasi_id)
// {
//     $lokasi = Lokasi::with(['barangs.satuan', 'barangs.kategori'])->findOrFail($lokasi_id);

//     // Format konten QR Code yang singkat
//     $qrContent = "RUANGAN: {$lokasi->nama_lokasi}\n";
//     $qrContent .= "KODE: {$lokasi->kode_lokasi}\n";
//     $qrContent .= "LOKASI: {$lokasi->gedung} L.{$lokasi->lantai} R.{$lokasi->ruang}\n";
//     $qrContent .= "PJ: ".($lokasi->user->name ?? '-')."\n";
//     $qrContent .= "JUMLAH ASET: ".count($lokasi->barangs)." item\n";
//     $qrContent .= "SCAN UNTUK DETAIL LENGKAP";

//     // Generate & simpan QR Code
//     $qrDir = public_path('qrcode-ruangan');
//     if (!file_exists($qrDir)) {
//         mkdir($qrDir, 0777, true);
//     }
//     $qrFile = $qrDir . '/' . $lokasi->kode_lokasi . '.png';
    
//     if (!file_exists($qrFile)) {
//         $qrCode = new QrCode($qrContent);
//         $writer = new PngWriter();
//         $result = $writer->write($qrCode);
//         $qrImage = $result->getString();
//         file_put_contents($qrFile, $qrImage);
//     }

//     $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
//     $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

//     $pdf = PDF::loadView('label.cetak-ruangan', [
//         'lokasi' => $lokasi,
//         'barangs' => $lokasi->barangs,
//         'qrCodePath' => 'qrcode-ruangan/' . $lokasi->kode_lokasi . '.png',
//         'logoInstansi' => $logoInstansi
//     ]);

//     return $pdf->stream('label-ruangan-'.$lokasi->kode_lokasi.'.pdf');
// }

public function cetakLabelRuangan($lokasi_id)
{
    $lokasi = Lokasi::with(['barangs.satuan', 'barangs.kategori', 'barangs.user'])
    ->findOrFail($lokasi_id);

    // Format konten QR Code yang singkat
    $qrContent = "RUANGAN: {$lokasi->nama_lokasi}\n";
    $qrContent .= "KODE: {$lokasi->kode_lokasi}\n";
    $qrContent .= "LOKASI: {$lokasi->gedung} L.{$lokasi->lantai} R.{$lokasi->ruang}\n";
    $qrContent .= "PJ: ".(auth()->user()->name ?? '-')."\n";
    $qrContent .= "JUMLAH ASET: ".count($lokasi->barangs)." item\n";
    $qrContent .= "SCAN UNTUK DETAIL LENGKAP";

    // Generate & simpan QR Code
    $qrDir = public_path('qrcode-ruangan');
    if (!file_exists($qrDir)) {
        mkdir($qrDir, 0777, true);
    }
    $qrFile = $qrDir . '/' . $lokasi->kode_lokasi . '.png';
    
    // Selalu generate QR code (atau hanya jika belum ada)
    if (!file_exists($qrFile)) {
        $qrCode = new QrCode($qrContent);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrImage = $result->getString();
        file_put_contents($qrFile, $qrImage);
    }

    $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
    $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

    $pdf = PDF::loadView('label.cetak-ruangan', [
        'lokasi' => $lokasi,
        'barangs' => $lokasi->barangs,
        'qrCodePath' => 'qrcode-ruangan/' . $lokasi->kode_lokasi . '.png',
        'logoInstansi' => $logoInstansi
    ]);

    // HAPUS BAGIAN INI (register_shutdown_function) 
    // agar file QR code tidak dihapus setelah PDF dibuat

    return $pdf->stream('label-ruangan-'.$lokasi->kode_lokasi.'.pdf');
}


}
