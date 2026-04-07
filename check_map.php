<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$petaSekolah = App\Models\Galeri::whereHas('post.kategori', function ($query) {
    $query->where('Judul', 'Peta Sekolah');
})
->with('fotos', 'post')
->latest()
->first();

if ($petaSekolah) {
    echo "Peta Sekolah found (ID " . $petaSekolah->id . ")\n";
    $firstFoto = $petaSekolah->fotos->first();
    if ($firstFoto) {
        var_dump($firstFoto->file);
    } else {
        echo "No fotos\n";
    }
} else {
    echo "Peta Sekolah not found\n";
}
