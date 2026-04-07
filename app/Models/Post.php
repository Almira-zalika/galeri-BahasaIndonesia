<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable = ['judul', 'kategori_id', 'isi', 'user_id', 'status'];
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
