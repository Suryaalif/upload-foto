<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'category_id',
        'user_id',
    ];

    /**
     * Relasi ke kategori (banyak foto milik 1 kategori)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi favorit → 1 foto bisa punya banyak favorit
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Cek apakah foto sudah difavoritkan oleh user tertentu
     */
    public function isFavoritedByUser($userId)
    {
        return $this->favorites()
                    ->where('user_id', $userId)
                    ->exists();
    }
}
