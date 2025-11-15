<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Post;

class GaleryController extends Controller
{
    public function index()
    {
        $galeri = Post::with(['kategori', 'galery.foto', 'likes', 'comments.user'])
            ->whereHas('kategori', fn($q) => $q->where('judul', 'galeri'))
            ->get();

        return view('guest.galeri', compact('galeri'));
    }

    public function show($id)
    {
        $post = Post::with(['kategori', 'galery.foto', 'likes', 'comments.user'])
            ->whereHas('kategori', fn($q) => $q->where('judul', 'galeri'))
            ->findOrFail($id);

        // Flatten all photos into one collection
        $allPhotos = $post->galery->flatMap(fn($g) => $g->foto);

        // Related albums (exclude current)
        $relatedAlbums = Post::with(['galery.foto'])
            ->whereHas('kategori', fn($q) => $q->where('judul', 'galeri'))
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        return view('guest.galeridetail', compact('post', 'allPhotos', 'relatedAlbums'));
    }
}
