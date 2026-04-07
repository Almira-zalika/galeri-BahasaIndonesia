<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== KATEGORIS ===\n";
foreach (App\Models\Kategori::all() as $k) {
    echo "  ID: {$k->id}, Judul: {$k->judul}\n";
}

echo "\n=== POSTS ===\n";
foreach (App\Models\Post::with('kategori')->get() as $p) {
    echo "  ID: {$p->id}, Judul: {$p->judul}, Status: {$p->status}, Kategori: " . ($p->kategori->judul ?? 'null') . "\n";
}

echo "\n=== GALERIS ===\n";
foreach (App\Models\Galeri::with(['fotos','post'])->get() as $g) {
    echo "  ID: {$g->id}, Post ID: {$g->post_id}, Status: " . ($g->status ? 'true' : 'false') . ", Post Judul: " . ($g->post->judul ?? 'null') . ", Fotos count: " . $g->fotos->count() . "\n";
}

echo "\n=== FOTOS ===\n";
foreach (App\Models\Foto::all() as $f) {
    $fullPath = storage_path('app/public/' . $f->file);
    $exists = file_exists($fullPath) ? 'EXISTS' : 'MISSING';
    echo "  ID: {$f->id}, Galeri ID: {$f->galeri_id}, File: {$f->file}, Storage: {$exists}\n";
}

echo "\n=== PETA SEKOLAH QUERY ===\n";
$petaSekolah = App\Models\Galeri::whereHas('post.kategori', function ($query) {
    $query->where('Judul', 'Peta Sekolah');
})->with('fotos', 'post')->latest()->first();
echo $petaSekolah ? "Found: ID {$petaSekolah->id}, Fotos: " . $petaSekolah->fotos->count() : "NOT FOUND";
echo "\n";

echo "\n=== GALERI SEKOLAH QUERY ===\n";
$galeris = App\Models\Galeri::whereHas('fotos')
    ->with(['fotos', 'post.user', 'post.kategori'])
    ->where('status', true)
    ->latest()
    ->take(5)
    ->get();
echo "Count: " . $galeris->count() . "\n";
foreach ($galeris as $g) {
    $firstFoto = $g->fotos->first();
    echo "  Galeri ID: {$g->id}, First foto: " . ($firstFoto ? $firstFoto->file : 'null') . "\n";
}

echo "\n=== FILES IN storage/app/public/galeri-fotos ===\n";
$dir = storage_path('app/public/galeri-fotos');
if (is_dir($dir)) {
    foreach (scandir($dir) as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  {$file}\n";
        }
    }
} else {
    echo "  Directory not found\n";
}

echo "\n=== SYMLINK CHECK ===\n";
$publicStorage = public_path('storage');
echo "public/storage exists: " . (file_exists($publicStorage) ? 'YES' : 'NO') . "\n";
echo "public/storage is link: " . (is_link($publicStorage) ? 'YES' : 'NO') . "\n";
if (is_link($publicStorage)) {
    echo "public/storage target: " . readlink($publicStorage) . "\n";
}
