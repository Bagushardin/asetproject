<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Lokasi extends Model
{
    use HasFactory;
    //use SoftDeletes;

    protected $primaryKey = 'id_lokasi';
    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'gedung',
        'lantai',
        'ruang',
        'jenis_ruang',
        'deskripsi',
        'user_id'
    ];


    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

   public function barangs()
{
    return $this->hasMany(Barang::class, 'lokasi_id', 'id_lokasi');
}
    

    public function pengadaans()
    {
        return $this->hasMany(Pengadaan::class);
    }



    // Scope untuk filter
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['gedung'] ?? false, fn($query, $gedung) =>
            $query->where('gedung', 'like', "%$gedung%"));
        
        $query->when($filters['lantai'] ?? false, fn($query, $lantai) =>
            $query->where('lantai', 'like', "%$lantai%"));
    }
}