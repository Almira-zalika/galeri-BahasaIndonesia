<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$fotos = App\Models\Foto::all();
foreach ($fotos as $f) {
    echo "ID: {$f->id}, File: {$f->file}, Galeri ID: " . ($f->galeri_id ?? 'null') . "\n";
}
