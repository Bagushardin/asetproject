<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'photo_path',
        // 'position',
        'phone',
        'address',
        'birthdate'
        // 'bio'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    

     public function getPhotoUrlAttribute()
    {
        return $this->photo_path 
            ? asset('storage/' . $this->photo_path)
            : asset('asset/img/avatars/avatar.png');
    }
    

    
}
