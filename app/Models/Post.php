<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    //
    protected $fillable = ['judul', 'slug', 'kategori_id', 'isi', 'user_id', 'status'];

    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->judul);
            }
        });

        static::updating(function (Post $post) {
            if ($post->isDirty('judul') && !$post->isDirty('slug')) {
                $post->slug = Str::slug($post->judul);
            }
        });
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    public function galeris()
    {
        return $this->hasMany(Galeri::class);
    }
}
