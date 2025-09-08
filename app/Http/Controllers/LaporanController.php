<?php

namespace App\Http\Controllers;

use DataTables;
use Dompdf\Dompdf;
use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\PDF;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Auth;



class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */



public function index(Request $request)
{
    $userRole = auth()->user()->roles;
    
    // Ambil data untuk dropdown filter
    $lokasis = Lokasi::all();
    $kategoris = Kategori::orderBy('nama_kategori')->get();

    // Query dasar
    $query = Barang::with(['kategori', 'lokasi'])
        ->when($request->filled('specific_date'), function($query) use ($request) {
            return $query->whereDate('tanggal', $request->specific_date);
        })
        ->when($request->filled('start_date') && $request->filled('end_date'), function($query) use ($request) {
            return $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        })
        ->when($request->filled('bulan') && $request->filled('tahun'), function($query) use ($request) {
            return $query->whereMonth('tanggal', $request->bulan)
                         ->whereYear('tanggal', $request->tahun);
        })
        ->when($request->filled('lokasi_id'), function($query) use ($request) {
            return $query->where('lokasi_id', $request->lokasi_id);
        })
        ->when($request->filled('kategori_id'), function($query) use ($request) {
            return $query->where('kategori_id', $request->kategori_id);
        });

    $laporans = $query->orderBy('tanggal', 'asc')
                     ->paginate(10)
                     ->withQueryString();

    return view('laporan.index', [
        'users' => Auth::user(),
        'laporans' => $laporans,
        'lokasis' => $lokasis,
        'kategoris' => $kategoris,
        'oldFilters' => $request->all()
    ]);
}

// public function cetak(Request $request)
// {
//     $userLogin = auth()->user()->roles;
//     $userId = auth()->user()->id_user;
    
//     $query = Barang::with(['kategori', 'lokasi']);
    
//     if($userLogin === 'staff'){
//         $query->where('user_id', $userId);
//         // $query = Barang::with(['kategori', 'lokasi']);
//     }

//     // Filter berdasarkan bulan jika dipilih
//     if ($request->bulan && $request->tahun) {
//         $query->whereYear('tanggal', $request->tahun)
//               ->whereMonth('tanggal', $request->bulan);
//     } 
//     // Filter berdasarkan tanggal jika dipilih
//     elseif ($request->tgl_mulai && $request->tgl_selesai) {
//         $query->whereBetween('tanggal', [$request->tgl_mulai, $request->tgl_selesai]);
//     }

//     if($request->lokasi_id){
//         $query->where('lokasi_id', $request->lokasi_id);
//     }

//     if($request->kategori_id){
//         $query->where('kategori_id', $request->kategori_id);
//     }

//     $laporans = $query->orderBy('tanggal')->get();

//     if ($request->bulan && $request->tahun) {
//         $monthName = DateTime::createFromFormat('!m', $request->bulan)->format('F');
//         $periode = $monthName . ' ' . $request->tahun;
//     } elseif ($request->tgl_mulai && $request->tgl_selesai) {
//         $periode = \Carbon\Carbon::parse($request->tgl_mulai)->translatedFormat('d F Y') . ' - ' . 
//                   \Carbon\Carbon::parse($request->tgl_selesai)->translatedFormat('d F Y');
//     } else {
//         $periode = 'Semua Periode';
//     }

//     $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
//         $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

//     $pdf = PDF::loadView('laporan.cetak', [
//         'logoInstansi' => $logoInstansi,
//         'laporans' => $laporans,
//         'filter' => [
//             'lokasi' => $request->lokasi_id ? Lokasi::find($request->lokasi_id)->nama_lokasi : 'Semua Lokasi',
//             'kategori' => $request->kategori_id ? Kategori::find($request->kategori_id)->nama_kategori : 'Semua Kategori',
//             'periode' => $periode,
//         ]
//     ])->setPaper('a4', 'landscape');
    
//     $filename = 'Laporan_Aset_' . ($request->lokasi_id ? str_replace(' ', '_', Lokasi::find($request->lokasi_id)->nama_lokasi) : 'Semua_Lokasi') . 
//                 '_' . ($periode != 'Semua Periode' ? str_replace(' ', '_', $periode) : 'Semua_Periode') . 
//                 '_' . \Carbon\Carbon::now()->format('Ymd_His') . '.pdf';
    
//     return $pdf->stream($filename);
// }
 public function cetak(Request $request)
    {
        $query = Barang::with(['kategori', 'lokasi', 'satuan']);
        
        // Filter berdasarkan tanggal spesifik jika dipilih
        if ($request->specific_date) {
            $query->whereDate('tanggal', $request->specific_date);
        } 
        // Filter berdasarkan bulan jika dipilih
        elseif ($request->bulan && $request->tahun) {
            $query->whereYear('tanggal', $request->tahun)
                  ->whereMonth('tanggal', $request->bulan);
        } 
        // Filter berdasarkan range tanggal jika dipilih
        elseif ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        // Filter tambahan
        if($request->lokasi_id){
            $query->where('lokasi_id', $request->lokasi_id);
        }

        if($request->kategori_id){
            $query->where('kategori_id', $request->kategori_id);
        }

        $laporans = $query->orderBy('tanggal')->get();

        // Bagian penentuan periode untuk tampilan
        if ($request->specific_date) {
            $periode = \Carbon\Carbon::parse($request->specific_date)->translatedFormat('d F Y');
        } elseif ($request->bulan && $request->tahun) {
            $monthName = DateTime::createFromFormat('!m', $request->bulan)->format('F');
            $periode = $monthName . ' ' . $request->tahun;
        } elseif ($request->start_date && $request->end_date) {
            $periode = \Carbon\Carbon::parse($request->start_date)->translatedFormat('d F Y') . ' - ' . 
                      \Carbon\Carbon::parse($request->end_date)->translatedFormat('d F Y');
        } else {
            $periode = 'Semua Periode';
        }

        $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
        $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

        $pdf = PDF::loadView('laporan.cetak', [
            'logoInstansi' => $logoInstansi,
            'laporans' => $laporans,
            'filter' => [
                'lokasi' => $request->lokasi_id ? Lokasi::find($request->lokasi_id)->nama_lokasi : 'Semua Lokasi',
                'kategori' => $request->kategori_id ? Kategori::find($request->kategori_id)->nama_kategori : 'Semua Kategori',
                'periode' => $periode,
            ]
        ])->setPaper('a4', 'landscape');
        
        $filename = 'Laporan_Aset_' . ($request->lokasi_id ? str_replace(' ', '_', Lokasi::find($request->lokasi_id)->nama_lokasi) : 'Semua_Lokasi') . 
                    '_' . ($periode != 'Semua Periode' ? str_replace(' ', '_', $periode) : 'Semua_Periode') . 
                    '_' . \Carbon\Carbon::now()->format('Ymd_His') . '.pdf';
        
        return $pdf->stream($filename);
    }

}