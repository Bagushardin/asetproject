<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use App\Models\Statuspengadaan;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class StatusPengadaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     return view('permintaan.index', [
    //         'users'       => Auth::user(),
    //         'permintaans' => DB::table('pengadaans')
    //                             ->leftJoin('statuspengadaans', 'pengadaans.id', '=', 'statuspengadaans.pengadaan_id')
    //                             ->select('pengadaans.*', 'statuspengadaans.status')
    //                             ->whereIn('pengadaans.id', function ($query) {
    //                                 $query->select(DB::raw('MAX(id)'))
    //                                     ->from('pengadaans')
    //                                     ->groupBy('nama_pengadaan');
    //                             })
    //                             ->orderBy('created_at', 'desc')
    //                             ->get()
    //     ]);
    // }

    public function index()
{
    return view('permintaan.index', [
        'users' => Auth::user(),
        'permintaans' => DB::table('pengadaans')
            ->leftJoin('statuspengadaans', 'pengadaans.id_pengadaan', '=', 'statuspengadaans.pengadaan_id')
            ->select(
                'pengadaans.*', 
                'statuspengadaans.status',
                'statuspengadaans.approval_level',
                'statuspengadaans.kepalabagian_approved',
                'statuspengadaans.purchase_approved'
            )
            ->whereIn('pengadaans.id_pengadaan', function ($query) {
                $query->select(DB::raw('MAX(id_pengadaan)'))
                    ->from('pengadaans')
                    ->groupBy('nama_pengadaan');
            })
            ->orderBy('pengadaans.created_at', 'desc')
            ->get()
    ]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return view('permintaan.show', [
            'users'     => Auth::user(),
            'pengadaan' => Pengadaan::find($id),
            'status'    => Statuspengadaan::find($id)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Statuspengadaan $statuspengadaan, $id)
    {
        return view('permintaan.edit', [
            'users'             => Auth::user(),
            'status'            => Statuspengadaan::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        Statuspengadaan::where('id_statuspengadaan', $id)
        ->update([
            'catatan'  => $request->catatan,
            'user_id' => Auth::id()
        ]);
        Alert::success('Berhasil !', 'Berhasil Mengirim Catatan');
        return redirect('/permintaan');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Statuspengadaan $statuspengadaan)
    {
        //
    }


 public function setPersetujuan($id)
{
    $status = Statuspengadaan::findOrFail($id); 
    $user = Auth::user();

    if (!$status) {
        return redirect()->back()->with('error', 'Status pengadaan tidak ditemukan.');
    }

    if ($user->roles === 'kepalabagianumum' && $status->approval_level === 'kepalabagianumum') {
        $status->update([
            'kepalabagian_approved' => true,
            'approval_level' => 'purchase',
            'user_id' => $user->id_user,
            'status' => 'pending'
        ]);
        
        Alert::success('Berhasil', 'Persetujuan Kepala Bagian Umum telah disimpan.');
    } 
    elseif ($user->roles === 'purchase' && $status->approval_level === 'purchase') {
        $status->update([
            'purchase_approved' => true,
            'approval_level' => 'completed',
            'status' => 'disetujui',
            'user_id' => $user->id_user
        ]);
        
        Alert::success('Berhasil', 'Persetujuan Purchase telah disimpan. Pengadaan disetujui!');
    }
    else {
        $errorMessage = match(true) {
            $user->roles === 'purchase' && $status->approval_level === 'kepalabagianumum' => 'Harus disetujui Kepala Bagian Umum terlebih dahulu',
            $user->roles === 'kepalabagianumum' && $status->approval_level !== 'kepalabagianumum' => 'Anda sudah memberikan persetujuan atau tahap tidak sesuai',
            default => 'Anda tidak memiliki akses untuk tindakan ini'
        };
        
        Alert::error('Gagal', $errorMessage);
    }

    return redirect()->back();
}
    

    public function setPenolakan($id)
{
    $status = Statuspengadaan::findOrFail($id);
    $user = Auth::user();

    // Boleh ditolak oleh salah satu dari dua role
    if (in_array($user->roles, ['kepalabagianumum', 'purchase'])) {
        $status->update([
            'status' => 'ditolak',
            'user_id' => $user->id_user,
            'approval_level' => 'completed',
            ($user->roles === 'kepalabagianumum' ? 'kepalabagian_approved' : 'purchase_approved') => false
        ]);
        
        Alert::success('Berhasil', 'Pengadaan Barang Ditolak');
    } else {
        Alert::error('Gagal', 'Anda tidak memiliki wewenang untuk menolak');
    }

    return redirect()->back();
}

    public function cetakPengadaanBarang($id)
    {
        $logoInstansiPath = storage_path('app/public/logo-instansi/logo.png');
        //$logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

        $pdf = new Dompdf();
        $pdf = PDF::loadView('permintaan.laporan-pengadaan', [
            'pengadaan'         => Pengadaan::find($id),
            'status'            => Statuspengadaan::find($id)
            //'logoInstansi'      => $logoInstansi,
        ]);

        return $pdf->download('laporan-pengadaan.pdf');
    }
}
