<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->handleRequest(new \Illuminate\Http\Request());

use App\Models\Post;
use Illuminate\Support\Str;

$posts = Post::whereNull('slug')->orWhere('slug', '')->get();
echo "Found {$posts->count()} posts with null/empty slug\n";

foreach ($posts as $post) {
    $post->slug = Str::slug($post->judul);
    $post->save();
    echo "  Fixed post #{$post->id}: '{$post->judul}' -> '{$post->slug}'\n";
}

echo "Done!\n";
