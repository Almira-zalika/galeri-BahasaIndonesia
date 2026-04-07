<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    //
    protected $fillable = ['galeri_id', 'file', 'Judul'];
    public function galeri()
    {
        return $this->belongsTo(Galeri::class);
    }
}
