<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Str;

// Fix slugs for all posts that don't have one
$posts = App\Models\Post::all();
foreach ($posts as $post) {
    if (empty($post->slug)) {
        $post->slug = Str::slug($post->judul);
        $post->save();
        echo "Fixed slug for Post {$post->id}: {$post->slug}\n";
    } else {
        echo "Post {$post->id} already has slug: {$post->slug}\n";
    }
}

// Final full state dump
echo "\n=== FINAL STATE ===\n";

echo "\nKategoris:\n";
foreach (App\Models\Kategori::all() as $k) {
    echo "  ID: {$k->id}, Judul: '{$k->Judul}'\n";
}

echo "\nPosts:\n";
foreach (App\Models\Post::with('kategori')->get() as $p) {
    echo "  ID: {$p->id}, Judul: {$p->judul}, Slug: {$p->slug}, Status: {$p->status}, Kategori: " . ($p->kategori->Judul ?? 'null') . "\n";
}

echo "\nGaleris:\n";
foreach (App\Models\Galeri::with(['fotos', 'post'])->get() as $g) {
    echo "  ID: {$g->id}, Post ID: {$g->post_id}, Status: " . ($g->status ? 'true' : 'false') . ", Fotos: " . $g->fotos->count() . "\n";
}

echo "\nFotos:\n";
foreach (App\Models\Foto::all() as $f) {
    $path = storage_path('app/public/' . $f->file);
    echo "  ID: {$f->id}, GaleriID: {$f->galeri_id}, File: {$f->file}, Exists: " . (file_exists($path) ? 'YES' : 'NO') . "\n";
}
