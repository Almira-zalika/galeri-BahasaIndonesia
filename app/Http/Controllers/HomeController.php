<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $posts = Post::where('status', 'published')
            ->with(['kategori', 'user', 'galeris.fotos']) 
            ->latest()
            ->take(6)
            ->get();

        $galeris = Galeri::whereHas ('fotos')
            ->with(['fotos', 'post.user', 'post.kategori'])
            ->where('status', true)
            ->latest()
            ->take(5)
            ->get();

        $petaSekolah = Galeri::whereHas('post.kategori', function ($query) {
            $query->where('judul', 'Peta Sekolah');
        })
        ->with('fotos', 'post')
        ->latest()
        ->first();

        return view('beranda', compact('posts', 'galeris', 'petaSekolah'));
    }


public function show(Post $post) 
{
    if ($post->status !== 'published') {
        abort(404);
    }
    $post->load(['kategori', 'user', 'galeris.fotos']);

    $allPhotos = collect();
    foreach ($post->galeris as $galeri) {  
        $allPhotos = $allPhotos->merge($galeri->fotos);
    }

    $heroImage = $allPhotos->first()?->file;

    $relatedPosts = Post::where('status', 'published')
        ->where('id', '!=', $post->id)
        ->whereHas('kategori', function ($query) {
            $query->where('judul', '!=', 'Peta Sekolah');
        })
        ->when($post->kategori_id, function ($query) use ($post) {
            $query->where('kategori_id', $post->kategori_id);
        })
        ->with(['kategori', 'user', 'galeris.fotos'])
        ->latest()
        ->take(4)
        ->get();

    return view('post-detail', compact('post', 'allPhotos', 'heroImage', 'relatedPosts'));
    }

    public function semuaPostingan()
    {
        $posts = Post::where('status', 'published')
            ->with(['kategori', 'user', 'galeris.fotos'])
            ->latest()
            ->get();

        return view('arsip_berita', compact('posts'));
    }
}