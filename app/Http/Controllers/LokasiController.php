<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class LokasiController extends Controller
{
    public function index(Request $request)
    {
        return view('lokasi.index', [
            'users' => Auth::user(),
            'lokasis' => Lokasi::filter($request->only(['gedung', 'lantai']))->get()
        ]);
    }

    public function create()
    {
        return view('lokasi.create', [
            'users' => Auth::user(),
            'jenisRuang' => ['Kantor', 'Kelas', 'Lab', 'Gudang', 'Ruang Meeting', 'Lainnya']
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_lokasi' => 'required|unique:lokasis|max:20',
            'nama_lokasi' => 'required|max:100',
            'gedung' => 'required|max:50',
            'lantai' => 'required|max:20',
            'ruang' => 'required|max:50',
            'jenis_ruang' => 'required|max:30',
            'deskripsi' => 'required'
        ]);

        // Generate kode lokasi jika kosong
        if (empty($validated['kode_lokasi'])) {
            $validated['kode_lokasi'] = $this->generateKodeLokasi(
                $validated['gedung'],
                $validated['lantai'],
                $validated['ruang']
            );
        }

        $validated['user_id'] = auth()->user()->id_user;
        $validated['kode_lokasi'] = strtoupper($validated['kode_lokasi']);

        Lokasi::create($validated);
        Alert::success('Berhasil', 'Lokasi berhasil ditambahkan');
        return redirect('/lokasi');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', [
            'users' => Auth::user(),
            'lokasi' => $lokasi,
            'jenisRuang' => ['Kantor', 'Kelas', 'Lab', 'Gudang', 'Ruang Meeting', 'Lainnya']
        ]);
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $rules = [
            'nama_lokasi' => 'required|max:100',
            'gedung' => 'required|max:50',
            'lantai' => 'required|max:20',
            'ruang' => 'required|max:50',
            'jenis_ruang' => 'required|max:30',
            'deskripsi' => 'required'
        ];

        if ($request->kode_lokasi != $lokasi->kode_lokasi) {
            $rules['kode_lokasi'] = 'required|unique:lokasis|max:20';
        }

        $validated = $request->validate($rules);
        $validated['user_id'] = auth()->user()->id_user;

        $lokasi->update($validated);
        Alert::success('Berhasil', 'Lokasi berhasil diperbarui');
        return redirect('/lokasi');
    }
    // Helper untuk generate kode lokasi
    protected function generateKodeLokasi($gedung, $lantai, $ruang)
    {
        $kodeGedung = preg_replace('/[^A-Z]/', '', strtoupper($gedung));
        $kodeLantai = preg_replace('/[^0-9]/', '', $lantai);
        $kodeRuang = preg_replace('/[^0-9]/', '', $ruang);

        return implode('-', array_filter([
            $kodeGedung ?: 'G',
            $kodeLantai ? 'L' . $kodeLantai : null,
            $kodeRuang ? 'R' . $kodeRuang : null
        ]));
    }
  
  public function destroy(Lokasi $lokasi)
    {
        Lokasi::destroy($lokasi->id_lokasi);
        Alert::success('Berhasil', 'Berhasil Menghapus Kategori');
        return redirect('/lokasi');
    }


    

}