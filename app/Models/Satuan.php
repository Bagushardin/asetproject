<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_satuan';
    protected $guarded = ['id_satuan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
