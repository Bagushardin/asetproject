<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Satuan;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\PDF;
use Endroid\QrCode\QrCode;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use Dompdf\Dompdf;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;



class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     * Controller utama dari koding tersebut
     */
    // public function index()
    // {
    //     $userLogin = auth()->user()->roles;

    //     if($userLogin == 'staff'){
    //         // $barangs = Barang::where('user_id', auth()->user()->id)->get();
    //         // $kategoris = Kategori::where('user_id', auth()->user()->id)->get();
    //         $lokasis = Lokasi::where('user_id', auth()->user()->id_user)->get();
    //         $barangs = Barang::all();
    //         $kategoris = Kategori::all();
    //         // $lokasis = Lokasi::all();

    //     } else {
    //         $barangs = Barang::all();
    //         $kategoris = Kategori::all();
    //         $lokasis = Lokasi::all();
    //     }
        
    //     return view('barang.index', [
    //         'users'   => Auth::user(),
    //         'barangs' => $barangs,
    //         'kategoris' => $kategoris,
    //         'lokasis' => $lokasis
    //     ]);
    // }


    public function index()
{
    $userLogin = auth()->user()->roles;

    if($userLogin == 'staff'){
        $lokasis = Lokasi::where('user_id', auth()->user()->id_user)->get();
        $barangs = Barang::all();
        $kategoris = Kategori::all();
    } else {
        $barangs = Barang::all();
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
    }
    
    // Ambil data gedung dan lantai unik untuk filter
    $gedungs = Lokasi::distinct()->pluck('gedung')->filter()->values();
    $lantais = Lokasi::distinct()->pluck('lantai')->filter()->values();
    
    return view('barang.index', [
        'users'     => Auth::user(),
        'barangs'   => $barangs,
        'kategoris' => $kategoris,
        'lokasis'   => $lokasis,
        'gedungs'   => $gedungs,
        'lantais'   => $lantais
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('barang.create', [
            'users'     => Auth::user(),
            'kategoris' => Kategori::all(),
            'lokasis'   => Lokasi::all(),
            'satuans'   => Satuan::all(),
        ]); 
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal'       => 'required|date', 
        'nama'          => 'required',
        'deskripsi'     => 'required',
        'gambar'        => 'required|mimes:jpeg,png,jpg',
        'harga'         => 'required|numeric',
        'quantity'      => 'required|numeric',
        'kategori_id'   => 'required',
        'lokasi_id'     => 'required',
        'satuan_id'     => 'required'
    ]);

    try {
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = $file->getClientOriginalName();
            $destinationPath = public_path('gambar-barang');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $fileName);
            $validated['gambar'] = 'gambar-barang/' . $fileName;
        }
        
        $lokasi = Lokasi::findOrFail($validated['lokasi_id']);
        $kategori = Kategori::find($validated['kategori_id']);
        $satuan = Satuan::find($validated['satuan_id']);
        $kategoriSingkat = strtoupper(substr($kategori->nama_kategori, 0, 3));
        $tahun = date('Y');
        $baseKode = $lokasi->kode_lokasi . '-' . $kategoriSingkat . '-' . $tahun;
        $lastItem = Barang::where('kode_barang', 'like', $baseKode . '%')
            ->orderBy('kode_barang', 'desc')
            ->first();
        
        $nextNumber = 1;
        if ($lastItem) {
            $parts = explode('-', $lastItem->kode_barang);
            $lastNumber = (int) end($parts);
            $nextNumber = $lastNumber + 1;
        }
        
        $validated['kode_barang'] = $baseKode . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Gabungkan data untuk QR code
        $qrContent = "Kode: {$validated['kode_barang']}\n";
        $qrContent .= "Nama: {$validated['nama']}\n";
        $qrContent .= "Deskripsi: {$validated['deskripsi']}\n";
        $qrContent .= "Quantity: {$validated['quantity']}\n";
        $qrContent .= "Kategori: {$kategori->nama_kategori}\n";
        $qrContent .= "Lokasi: {$lokasi->nama_lokasi}\n";
        $qrContent .= "Satuan: {$satuan->nama}";

        // Generate QR Code
        $qrCode = new QrCode($qrContent);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrImage = $result->getString();
        $qrPath = public_path('qrcode-barang');
        if (!file_exists($qrPath)) {
            mkdir($qrPath, 0777, true);
        }
        file_put_contents($qrPath . '/' . $validated['kode_barang'] . '.png', $qrImage);

        // TANGGAL SUDAH DIAMBIL DARI INPUT USER, TIDAK PERLU DI-SET MANUAL
        $validated['user_id'] = auth()->user()->id_user;

        // Cek apakah kode barang sudah ada sebelum membuat
        if (Barang::where('kode_barang', $validated['kode_barang'])->exists()) {
            Alert::error('Gagal', 'Kode barang sudah ada! Silahkan coba lagi.');
            return redirect()->back()->withInput();
        }

        Barang::create($validated);
        Alert::success('Berhasil', 'Berhasil Menambahkan Barang!');
        return redirect('/barang');

    } catch (QueryException $e) {
        // Tangani error database lainnya
        if ($e->errorInfo[1] == 1062) { // Error code for duplicate entry
            Alert::error('Gagal', 'Kode barang sudah ada! Sistem akan mencoba membuat kode baru.');
            
            // Coba buat kode baru dengan nomor berikutnya
            $nextNumber++;
            $validated['kode_barang'] = $baseKode . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            
            // Coba simpan lagi dengan kode baru
            try {
                Barang::create($validated);
                Alert::success('Berhasil', 'Barang berhasil ditambahkan dengan kode baru!');
                return redirect('/barang');
            } catch (QueryException $e) {
                Alert::error('Gagal', 'Terjadi kesalahan saat menyimpan barang.');
                return redirect()->back()->withInput();
            }
        } else {
            Alert::error('Gagal', 'Terjadi kesalahan saat menyimpan barang: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    } catch (\Exception $e) {
        Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
        return redirect()->back()->withInput();
    }
}


    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        $qrCode = new QrCode($barang->kode_barang);
        return view('barang.show', [
            'users'     => Auth::user(),
            'barang'    => $barang,
            'qrCode'    => $qrCode
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', [
            'users'     => Auth::user(),
            'barang'    => $barang,
            'kategoris' => Kategori::all(),
            'lokasis'   => Lokasi::all(),
            'satuans'   => Satuan::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Barang $barang)
    // {
    //     $rules = [
    //         'nama'          => 'required',
    //         'deskripsi'     => 'required',
    //         'gambar'        => 'image|file',
    //         'harga'         => 'required|numeric',
    //         'quantity'      => 'required|numeric',
    //         'kategori_id'   => 'required',
    //         'lokasi_id'     => 'required',
    //         'satuan_id'     => 'required'
    //     ];

    //     $validated = $request->validate($rules);

    //     if($request->hasFile('gambar')){
    //         if($barang->gambar){
    //             Storage::delete($barang->gambar);
    //         }
    //         $file = $request->file('gambar');
    //         $fileName = $file->getClientOriginalName();
    //         Storage::disk('public')->put('gambar-barang/' .$fileName, file_get_contents($file));
    //         $validated['gambar'] = 'gambar-barang/' .$fileName;
    //     }

    //     $validated['user_id'] = auth()->user()->id;

    //     Barang::where('id', $barang->id)
    //         ->update($validated);
        
    //     Alert::success('Berhasil !', 'Berhasil Mengedit Barang');
    //     return redirect('/barang');
    // }

  public function update(Request $request, Barang $barang)
{
    $validated = $request->validate([
        'nama'        => 'required',
        'deskripsi'   => 'required',
        'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'harga'       => 'required|numeric',
        'quantity'    => 'required|numeric',
        'kategori_id' => 'required',
        'lokasi_id'   => 'required',
        'satuan_id'   => 'required'
    ]);

    try {
        // Handle gambar upload
        if ($request->hasFile('gambar')) {
            if ($barang->gambar && file_exists(public_path($barang->gambar))) {
                unlink(public_path($barang->gambar));
            }
            $file = $request->file('gambar');
            $fileName = time().'_'. Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destinationPath = public_path('gambar-barang');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $fileName);
            $validated['gambar'] = 'gambar-barang/'.$fileName;
        } else {
            $validated['gambar'] = $barang->gambar;
        }

        // Relasi
        $lokasi = \App\Models\Lokasi::findOrFail($validated['lokasi_id']);
        $kategori = \App\Models\Kategori::findOrFail($validated['kategori_id']);
        $satuan = \App\Models\Satuan::findOrFail($validated['satuan_id']);

        // Generate kode_barang jika kategori/lokasi/tahun berubah
        $kategoriSingkat = strtoupper(substr($kategori->nama_kategori, 0, 3));
        $tahun = date('Y');
        $baseKode = $lokasi->kode_lokasi . '-' . $kategoriSingkat . '-' . $tahun;

        if (!str_starts_with($barang->kode_barang, $baseKode)) {
            $lastItem = \App\Models\Barang::where('kode_barang', 'like', $baseKode.'%')
                ->orderBy('kode_barang', 'desc')
                ->first();
            $lastNumber = $lastItem ? (int) substr($lastItem->kode_barang, -3) : 0;
            $nextNumber = $lastNumber + 1;
            $validated['kode_barang'] = $baseKode . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // Hapus QR code lama jika ada
            $oldQrPath = public_path('qrcode-barang/'.$barang->kode_barang.'.png');
            if (file_exists($oldQrPath)) {
                unlink($oldQrPath);
            }
        } else {
            $validated['kode_barang'] = $barang->kode_barang;
        }

        // Generate QR Code baru
        $qrContent = "Kode: {$validated['kode_barang']}\n";
        $qrContent .= "Nama: {$validated['nama']}\n";
        $qrContent .= "Deskripsi: {$validated['deskripsi']}\n";
        $qrContent .= "Quantity: {$validated['quantity']}\n";
        $qrContent .= "Kategori: {$kategori->nama_kategori}\n";
        $qrContent .= "Lokasi: {$lokasi->nama_lokasi}\n";
        $qrContent .= "Satuan: {$satuan->nama}";

        $qrCode = new \Endroid\QrCode\QrCode($qrContent);
        $writer = new \Endroid\QrCode\Writer\PngWriter();
        $result = $writer->write($qrCode);
        $qrImage = $result->getString();
        $qrPath = public_path('qrcode-barang');
        if (!file_exists($qrPath)) {
            mkdir($qrPath, 0777, true);
        }
        file_put_contents($qrPath.'/'.$validated['kode_barang'].'.png', $qrImage);

        $validated['user_id'] = auth()->user()->id_user;

        $barang->update($validated);

        Alert::success('Berhasil', 'Data barang berhasil diperbarui!');
        return redirect()->route('barang.index');
    } catch (\Exception $e) {
        Log::error('Update Barang Error: '.$e->getMessage());
        Alert::error('Gagal', 'Gagal memperbarui data barang: '.$e->getMessage());
        return back()->withInput();
    }
}
    
 
    /**
     * Remove the specified resource from storage.
     */

     public function destroy(Barang $barang)
{
    try {
        $barang->delete(); 
        return back()->with('success', 'Barang berhasil dihapus');
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal menghapus: '.$e->getMessage());
    }
}

    public function cetakLabel(Barang $id)
    { 
        $barang = Barang::find($id->id_barang);

        $qrCodePath = public_path('qrcode-barang/' . $barang->kode_barang . '.png'); // Replace with the actual path to your QR code image_path('qrcode-barang/' . $barang->kode_barang . '.png');
        // $logoInstansiPath = storage_path('app/public/logo-instansi/logo.png');

        $qrCode = base64_encode(file_get_contents($qrCodePath));
        // $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));

        $logoInstansiPath = public_path('asset/img/icons/icon-poltek.jpg');
        $logoInstansi = base64_encode(file_get_contents($logoInstansiPath));


        $pdf = PDF::loadView('barang.label', [
            'users'         => Auth::user(),
            'barang'        => $barang,
            'qrCode'        => $qrCode,
            'logoInstansi'  => $logoInstansi
        ]);

        return $pdf->stream('label.pdf');
    }
    public function data(Request $request)
{
    $query = Barang::with(['kategori_id', 'lokasi_id']);

    if ($request->kategori) {
        $query->whereHas('kategori_id', function($q) use ($request) {
            $q->where('nama_kategori', $request->kategori);
        });
    }
    
    if ($request->lokasi) {
        $query->whereHas('lokasi_id', function($q) use ($request) {
            $q->where('nama_lokasi', $request->lokasi);
        });
    }
    
    return $query->get();
}
}
