<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index()
    {
        $photos = Photo::with('category')->latest()->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('photos.index', [
            'photos'           => $photos,
            'categories'       => $categories,
            'selectedCategory' => null,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo'       => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $fileName = time() . '_' . uniqid() . '.' . $request->photo->extension();

        $request->photo->storeAs('public/photos', $fileName);

        Photo::create([
            'filename'    => $fileName,
            'category_id' => $request->category_id,
        ]);

        return back()->with('success', 'Foto berhasil diupload!');
    }

    public function download($id)
    {
        $photo = Photo::findOrFail($id);
        $path = storage_path('app/public/photos/' . $photo->filename);

        if (!file_exists($path)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        return response()->download($path);
    }

    public function destroy($id)
    {
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak punya akses menghapus foto!');
        }

        $photo = Photo::findOrFail($id);

        Storage::delete('public/photos/' . $photo->filename);
        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus!');
    }

    public function filter($id)
    {
        $categories       = Category::orderBy('name')->get();
        $selectedCategory = Category::findOrFail($id);

        $photos = Photo::with('category')
            ->where('category_id', $id)
            ->latest()
            ->paginate(12);

        return view('photos.index', [
            'photos'           => $photos,
            'categories'       => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
