<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_blocked',
        'failed_attempts'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 🔥 CEK ROLE USER
     */

    // SUPER ADMIN
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    // ADMIN (Super Admin otomatis dianggap admin juga)
    public function isAdmin()
    {
        return $this->role === 'admin' || $this->role === 'super_admin';
    }

    // USER biasa
    public function isUser()
    {
        return $this->role === 'user';
    }

    /**
     * 🔥 RELASI FAVORIT
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritePhotos()
    {
        return $this->belongsToMany(Photo::class, 'favorites');
    }
}
