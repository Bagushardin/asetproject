<?php

namespace App\Models;

use App\Models\User;
use App\Models\Lokasi;
use App\Models\Satuan;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $primaryKey = 'id_barang';
    // protected $dates = ['deleted_at'];
    protected $fillable = ['kode_barang', 'gambar', 'nama', 'deskripsi', 'tanggal', 'harga','quantity', 'user_id', 'kategori_id', 'lokasi_id', 'satuan_id'];


    protected $casts = [
    'deleted_at' => 'datetime',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

    // public function kategori()
    // {
    //     return $this->belongsTo(Kategori::class)->withDefault([
    //         'nama_kategori' => 'Tanpa Kategori'
    //     ]);
    // }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id_kategori');
    }

    // public function lokasi()
    // {
    //     return $this->belongsTo(Lokasi::class)->withDefault([
    //         'nama_lokasi' => 'Tanpa Lokasi'
    //     ]);
    // }

    public function lokasi()
{
    return $this->belongsTo(Lokasi::class, 'lokasi_id', 'id_lokasi');
}
    

    public function satuan()
    {
        // return $this->belongsTo(Satuan::class)->withDefault([
        //     'nama' => 'Tanpa Satuan'
        // ]);

        return $this->belongsTo(Satuan::class, 'satuan_id', 'id_satuan');
    }


}
