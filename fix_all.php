<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kategori;
use App\Models\Galeri;
use App\Models\Foto;
use App\Models\Post;

// 1. Fix kategori juduls - show current state and update
$kategoris = Kategori::all();
echo "=== Fixing Kategoris ===\n";
foreach ($kategoris as $k) {
    echo "  ID: {$k->id}, Current Judul: '{$k->Judul}'\n";
}

// Check if 'Peta Sekolah' kategori exists
$petaKat = Kategori::where('Judul', 'Peta Sekolah')->first();
if (!$petaKat) {
    // Try to find an empty one to use, or create new
    $emptyKat = Kategori::where('Judul', '')->orWhereNull('Judul')->first();
    if ($emptyKat) {
        $emptyKat->Judul = 'Peta Sekolah';
        $emptyKat->save();
        $petaKat = $emptyKat;
        echo "  Updated empty Kategori ID {$petaKat->id} to 'Peta Sekolah'\n";
    } else {
        $petaKat = Kategori::create(['Judul' => 'Peta Sekolah']);
        echo "  Created new Kategori 'Peta Sekolah' with ID {$petaKat->id}\n";
    }
}

// Set meaningful names for other empty kategoris
$remaining = Kategori::where('Judul', '')->orWhereNull('Judul')->get();
$names = ['Galeri Sekolah', 'Berita'];
$i = 0;
foreach ($remaining as $k) {
    if (isset($names[$i])) {
        $k->Judul = $names[$i];
        $k->save();
        echo "  Updated Kategori ID {$k->id} to '{$names[$i]}'\n";
        $i++;
    }
}

// 2. Create a Post for Peta Sekolah if none exists
$petaPost = Post::whereHas('kategori', function($q) use ($petaKat) {
    $q->where('id', $petaKat->id);
})->first();

if (!$petaPost) {
    $petaPost = Post::create([
        'judul' => 'Peta Sekolah SMK Indonesia Digital',
        'kategori_id' => $petaKat->id,
        'isi' => 'Denah dan lokasi ruangan SMK Indonesia Digital',
        'user_id' => 1,
        'status' => 'published',
    ]);
    echo "  Created Post 'Peta Sekolah' with ID {$petaPost->id}\n";
} else {
    echo "  Peta Post already exists: ID {$petaPost->id}\n";
}

// 3. Create a Galeri for Peta Sekolah if none exists
$petaGaleri = Galeri::where('post_id', $petaPost->id)->first();
if (!$petaGaleri) {
    $petaGaleri = Galeri::create([
        'post_id' => $petaPost->id,
        'status' => true,
    ]);
    echo "  Created Galeri for Peta with ID {$petaGaleri->id}\n";
} else {
    echo "  Peta Galeri already exists: ID {$petaGaleri->id}\n";
}

// 4. Create a Foto for the Peta Galeri
$petaFoto = Foto::where('galeri_id', $petaGaleri->id)->first();
if (!$petaFoto) {
    $petaFoto = Foto::create([
        'galeri_id' => $petaGaleri->id,
        'file' => 'galeri-fotos/peta_sekolah.png',
        'judul' => 'Peta Sekolah',
    ]);
    echo "  Created Foto for Peta with ID {$petaFoto->id}\n";
} else {
    // Update file path if needed
    if ($petaFoto->file !== 'galeri-fotos/peta_sekolah.png') {
        $petaFoto->file = 'galeri-fotos/peta_sekolah.png';
        $petaFoto->save();
        echo "  Updated Peta Foto file path\n";
    } else {
        echo "  Peta Foto already correct: {$petaFoto->file}\n";
    }
}

// 5. Verify the Peta Sekolah query works now
echo "\n=== Verification ===\n";
$result = Galeri::whereHas('post.kategori', function ($query) {
    $query->where('Judul', 'Peta Sekolah');
})->with('fotos', 'post')->latest()->first();

if ($result && $result->fotos->isNotEmpty()) {
    echo "Peta Sekolah OK! File: " . $result->fotos->first()->file . "\n";
    $path = storage_path('app/public/' . $result->fotos->first()->file);
    echo "File exists: " . (file_exists($path) ? 'YES' : 'NO') . "\n";
} else {
    echo "Peta Sekolah still NOT working!\n";
}

// 6. Verify Galeri Sekolah
$galeris = Galeri::whereHas('fotos')
    ->with(['fotos', 'post.user', 'post.kategori'])
    ->where('status', true)
    ->latest()
    ->take(5)
    ->get();
echo "Galeri Sekolah count: " . $galeris->count() . "\n";
foreach ($galeris as $g) {
    $f = $g->fotos->first();
    echo "  Galeri {$g->id}: " . ($f ? $f->file : 'no foto') . "\n";
    if ($f) {
        $path = storage_path('app/public/' . $f->file);
        echo "    File exists: " . (file_exists($path) ? 'YES' : 'NO') . "\n";
    }
}
