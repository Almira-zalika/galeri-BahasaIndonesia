<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    //
    protected $fillable = ['post_id', 'position', 'status'];
    public function fotos ()
    {
        return $this->hasMany(Foto::class);
    }
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
