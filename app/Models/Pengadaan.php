<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_pengadaan';
    protected $guarded = ['id_pengadaan'];
    protected $fillable = [
        'nama_pengadaan',
        'quantity',
        'deskripsi',
        'kategori_id',
        'lokasi_id',
        'user_id',
        'tanggal_pengajuan',
        'status',
        'barang_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class)->withDefault([
            'nama_lokasi' => 'Tanpa Lokasi'
        ]);
    }

      public function statusPengadaans()
    {
        return $this->hasMany(StatusPengadaan::class, 'pengadaan_id', 'id_pengadaan');
    }

    public function barang() {
        return $this->belongsTo(Barang::class);
    }

   public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id', 'id_kategori');
}

}
