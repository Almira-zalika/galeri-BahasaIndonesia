<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(\Illuminate\Http\Request::capture());

echo "=== ALL POSTS ===\n";
$posts = \App\Models\Post::all();
foreach ($posts as $p) {
    echo "Post #{$p->id}: {$p->judul} (slug: {$p->slug})\n";
    $galeris = $p->galeris;
    if ($galeris->isEmpty()) {
        echo "  -> NO GALERI\n";
    } else {
        foreach ($galeris as $g) {
            echo "  -> Galeri #{$g->id}\n";
            $fotos = $g->fotos;
            if ($fotos->isEmpty()) {
                echo "     -> NO FOTOS\n";
            } else {
                foreach ($fotos as $f) {
                    $exists = file_exists(storage_path('app/public/' . $f->file));
                    echo "     -> Foto #{$f->id}: {$f->file} (exists: " . ($exists ? 'YES' : 'NO') . ")\n";
                }
            }
        }
    }
}

echo "\n=== FILES IN galeri-fotos ===\n";
$dir = storage_path('app/public/galeri-fotos');
if (is_dir($dir)) {
    foreach (scandir($dir) as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  $file (" . filesize("$dir/$file") . " bytes)\n";
        }
    }
} else {
    echo "  Directory does not exist\n";
}

echo "\n=== FILES IN livewire-tmp (public) ===\n";
$dir2 = storage_path('app/public/livewire-tmp');
if (is_dir($dir2)) {
    foreach (scandir($dir2) as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  $file (" . filesize("$dir2/$file") . " bytes)\n";
        }
    }
} else {
    echo "  Directory does not exist\n";
}
