<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$f = App\Models\Foto::where('file', 'like', '%GANTI%')->first();
if ($f) {
    $f->file = 'galeri-fotos/peta_sekolah.png';
    $f->save();
    echo "Updated Peta Sekolah.\n";
}

$f2 = App\Models\Foto::where('file', 'galeri-fotos/01KKDBMTRNG5V34T4APSQCNTXQ.jpeg')
    ->orWhere('file', '01KKDBMTRNG5V34T4APSQCNTXQ.jpeg')
    ->first();
if ($f2) {
    $f2->file = 'galeri-fotos/galeri_sekolah.png';
    $f2->save();
    echo "Updated Galeri Sekolah.\n";
} else {
    $f3 = App\Models\Foto::where('file', '!=', 'galeri-fotos/peta_sekolah.png')->first();
    if ($f3) {
         $f3->file = 'galeri-fotos/galeri_sekolah.png';
         $f3->save();
         echo "Updated Galeri Sekolah fallback.\n";
    }
}
