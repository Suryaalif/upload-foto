<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Photo;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Tambah / Hapus favorit (AJAX)
     */
    public function toggle($photoId)
    {
        $photo = Photo::findOrFail($photoId);
        $user  = auth()->user();

        // Cari apakah favorit sudah ada
        $exists = Favorite::where('user_id', $user->id)
                          ->where('photo_id', $photoId)
                          ->first();

        if ($exists) {
            // Jika ada → hapus favorit
            $exists->delete();

            return response()->json([
                'status' => 'removed',
                'count'  => $photo->favorites()->count(),
            ]);
        }

        // Jika belum ada → tambahkan
        Favorite::create([
            'user_id'  => $user->id,
            'photo_id' => $photoId,
        ]);

        return response()->json([
            'status' => 'added',
            'count'  => $photo->favorites()->count(),
        ]);
    }

    /**
     * Halaman daftar semua foto yang difavoritkan user
     */
    public function index()
    {
        // FIX: tidak pakai ->get(), karena favoritePhotos sudah collection
        $favorites = auth()->user()->favoritePhotos;

        return view('favorites.index', compact('favorites'));
    }
}
