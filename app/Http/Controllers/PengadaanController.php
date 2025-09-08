<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Pengadaan;
use App\Models\Kategori;
use App\Models\Satuan;
use Illuminate\Http\Request;
use App\Models\Statuspengadaan;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\PDF;
use RealRashid\SweetAlert\Facades\Alert;

class PengadaanController extends Controller
{


public function index(Request $request)
{
    // Query dasar dengan eager loading kategori
    $query = Pengadaan::with(['kategori'])
        ->leftJoinSub(
            DB::table('statuspengadaans')
                ->select('pengadaan_id', DB::raw('MAX(created_at) as latest_created_at'))
                ->groupBy('pengadaan_id'),
            'latest_status',
            function ($join) {
                $join->on('pengadaans.id_pengadaan', '=', 'latest_status.pengadaan_id');
            }
        )
        ->leftJoin('statuspengadaans', function ($join) {
            $join->on('latest_status.pengadaan_id', '=', 'statuspengadaans.pengadaan_id')
                 ->on('latest_status.latest_created_at', '=', 'statuspengadaans.created_at');
        })
        ->select('pengadaans.*', 'statuspengadaans.status');

    // Filter tanggal
    if ($request->filled('specific_date')) {
        $query->whereDate('pengadaans.created_at', $request->specific_date);
    } else {
        if ($request->filled('start_date')) {
            $query->whereDate('pengadaans.created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('pengadaans.created_at', '<=', $request->end_date);
        }
    }
    
    // Filter kategori
    if ($request->filled('kategori')) {
        $query->where('pengadaans.kategori_id', $request->kategori);
    }
    
    // Filter status
    if ($request->filled('status')) {
        $query->where('statuspengadaans.status', $request->status);
    }
    
    // Filter pencarian teks
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('pengadaans.nama_pengadaan', 'like', "%{$search}%")
              ->orWhereHas('kategori', function($q) use ($search) {
                  $q->where('nama_kategori', 'like', "%{$search}%");
              });
        });
    }

    // Eksekusi query dengan pagination dan sorting
    $pengadaans = $query->orderBy('pengadaans.created_at', 'desc')
                       ->paginate(10)
                       ->withQueryString();
    
    $kategories = Kategori::orderBy('nama_kategori')->get();
    
    return view('pengadaan.index', [
        'pengadaans' => $pengadaans,
        'kategories' => $kategories,
        'oldFilters' => $request->all(),
        'users' => Auth::user()
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengadaan.create', [
            'users'   => Auth::user(),
            'lokasis' => Lokasi::all(),
            'kategories' => Kategori::all(),
            'satuans' => Satuan::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'nama_pengadaan' => 'required|string|max:255',
//         'quantity' => 'required|integer|min:1',
//         'deskripsi' => 'required|string',
//         'kategori_id' => 'required|exists:kategoris,id',
//     ]);

//     try {
//         $pengadaan = Pengadaan::create([
//             'nama_pengadaan' => $validated['nama_pengadaan'],
//             'quantity' => $validated['quantity'],
//             'deskripsi' => $validated['deskripsi'],
//             'kategori_id' => $validated['kategori_id'],
//             'tanggal_pengajuan' => now(),
//             'user_id' => auth()->id(),
//         ]);

//         $pengadaan->statusPengadaan()->create([
//             'status' => 'pending',
//             'catatan' => 'Pengajuan awal'
//         ]);
        
//         Alert::success('Berhasil', 'Berhasil Mengajukan Pengadaan Barang');
//         return redirect('/pengadaan');

//     } catch (\Exception $e) {
//         Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
//         return back()->withInput();
//     }
// }


public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal_pengajuan' => 'required|date', 
        'nama_pengadaan' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'deskripsi' => 'required|string',
        'kategori_id' => 'required|exists:kategoris,id_kategori',
    ]);

    try {
        $pengadaan = Pengadaan::create([
            'nama_pengadaan' => $validated['nama_pengadaan'],
            'quantity' => $validated['quantity'],
            'deskripsi' => $validated['deskripsi'],
            'kategori_id' => $validated['kategori_id'],
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'], 
            'user_id' => auth()->user()->id_user,
        ]);

        $pengadaan->statusPengadaans()->create([
            'status' => 'pending',
            'catatan' => 'Pengajuan awal'
        ]);
        
        Alert::success('Berhasil', 'Berhasil Mengajukan Pengadaan Barang');
        return redirect('/pengadaan');

    } catch (\Exception $e) {
        Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
        return back()->withInput();
    }
}
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return view('pengadaan.show', [
            'users'     => Auth::user(),
            'pengadaan' => Pengadaan::find($id),
            'status'    => Statuspengadaan::find($id)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengadaan $pengadaan)
    {
        return view('pengadaan.edit', [
            'users'     => Auth::user(),
            'pengadaan' => $pengadaan,
            'kategories' => Kategori::all(),
            'status'    => Statuspengadaan::find($pengadaan->id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengadaan $pengadaan)
{
    // Validasi data input
    $validated = $request->validate([
        'nama_pengadaan' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'deskripsi' => 'required|string',
        'kategori_id' => 'required|exists:kategoris,id',
    ]);

    // Mulai transaksi database
    DB::beginTransaction();

    try {
        // Update data pengadaan
        $pengadaan->update([
            'nama_pengadaan' => $validated['nama_pengadaan'],
            'quantity' => $validated['quantity'],
            'deskripsi' => $validated['deskripsi'],
            'kategori_id' => $validated['kategori_id'],
            'user_id' => auth()->user()->id_user,
        ]);

        // Jika status masih pending, buat catatan perubahan
        if ($pengadaan->status == 'pending') {
            $pengadaan->statusPengadaan()->create([
                'status' => 'pending',
                'catatan' => 'Data pengajuan diperbarui',
                'user_id' => auth()->user()->id_user,
            ]);
        }

        // Commit transaksi
        DB::commit();

        Alert::success('Berhasil', 'Pengajuan berhasil diperbarui');
        return redirect()->route('pengadaan.show', $pengadaan->id_pengadaan);

    } catch (\Exception $e) {
        DB::rollBack();

        Alert::error('Gagal', 'Terjadi kesalahan saat memperbarui pengajuan');
        return back()->withInput();
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengadaan $pengadaan)
    {
        $pengadaan->delete();
        Statuspengadaan::where('pengadaan_id', $pengadaan->id_pengadaan)->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Pengadaan');
        return redirect('/pengadaan');
    }


    public function cetak(Request $request)
    {
        $pengadaans = Pengadaan::with(['kategori'])
            ->leftJoinSub(
                DB::table('statuspengadaans')
                    ->select('pengadaan_id', DB::raw('MAX(created_at) as latest_created_at'))
                    ->groupBy('pengadaan_id'),
                'latest_status',
                function ($join) {
                    $join->on('pengadaans.id_pengadaan', '=', 'latest_status.pengadaan_id');
                }
            )
            ->leftJoin('statuspengadaans', function ($join) {
                $join->on('latest_status.pengadaan_id', '=', 'statuspengadaans.pengadaan_id')
                     ->on('latest_status.latest_created_at', '=', 'statuspengadaans.created_at');
            })
            ->select('pengadaans.*', 'statuspengadaans.status');

        if ($request->filled('start_date')) {
            $pengadaans->whereDate('pengadaans.created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $pengadaans->whereDate('pengadaans.created_at', '<=', $request->end_date);
        }
        if ($request->filled('kategori')) {
            $pengadaans->where('pengadaans.kategori_id', $request->kategori);
        }
        if ($request->filled('status')) {
            $pengadaans->where('statuspengadaans.status', $request->status);
        }

        $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
        $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

        $pdf = PDF::loadView('pengadaan.cetak', [
            'logoInstansi' => $logoInstansi,
            'pengadaans' => $pengadaans->get(),
            'mulai' => $request->start_date,
            'selesai' => $request->end_date,
            'kategori' => Kategori::find($request->kategori),
            'status' => $request->status
        ]);

        return $pdf->stream('laporan_pengadaan.pdf');
    }
}
