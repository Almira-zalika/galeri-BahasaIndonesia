<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check post 2 kategori
$post2 = App\Models\Post::with('kategori')->find(2);
echo "Post 2: Judul={$post2->judul}, Kategori ID={$post2->kategori_id}, Kategori Judul=" . ($post2->kategori->Judul ?? 'null') . "\n";

// Need to make post 2 kategori = Peta Sekolah (ID 3)
// OR create a new post for peta sekolah  
$petaKat = App\Models\Kategori::where('Judul', 'Peta Sekolah')->first();
echo "Peta Sekolah Kategori ID: {$petaKat->id}\n";

// Check which galeri is linked to peta
$galeri3 = App\Models\Galeri::with(['post.kategori', 'fotos'])->find(3);
echo "Galeri 3: Post ID={$galeri3->post_id}, Post Kategori=" . ($galeri3->post->kategori->Judul ?? 'null') . "\n";

// The galeri 3 is linked to post 2, which has kategori_id that may not be 'Peta Sekolah'
// Fix: Update post 2's kategori to Peta Sekolah, or create a dedicated peta post

// Let's create a dedicated Peta Sekolah post
$petaPost = App\Models\Post::create([
    'judul' => 'Peta Sekolah SMK Indonesia Digital',
    'kategori_id' => $petaKat->id,
    'isi' => 'Denah dan lokasi ruangan SMK Indonesia Digital',
    'user_id' => $post2->user_id,
    'status' => 'published',
]);
echo "Created dedicated Peta Post ID: {$petaPost->id}\n";

// Update galeri 3 to point to the new peta post
$galeri3->post_id = $petaPost->id;
$galeri3->save();
echo "Updated Galeri 3 to point to Post {$petaPost->id}\n";

// Verify
$result = App\Models\Galeri::whereHas('post.kategori', function ($query) {
    $query->where('Judul', 'Peta Sekolah');
})->with('fotos', 'post.kategori')->latest()->first();

echo "\nFinal Peta Sekolah check:\n";
if ($result && $result->fotos->isNotEmpty()) {
    echo "  OK! Galeri ID: {$result->id}, Post: {$result->post->judul}, Kategori: {$result->post->kategori->Judul}, File: {$result->fotos->first()->file}\n";
} else {
    echo "  STILL BROKEN\n";
}
