<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Galeri;
use App\Models\Foto;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Extract photos before creating the post (photos is not a DB column)
        $photos = $data['photos'] ?? [];
        unset($data['photos']);

        // Create the post
        $record = static::getModel()::create($data);

        // Save uploaded photos to galeri + fotos tables
        if (!empty($photos)) {
            $galeri = Galeri::create([
                'post_id' => $record->id,
                'position' => 1,
                'status' => true,
            ]);

            foreach ($photos as $photoPath) {
                Foto::create([
                    'galeri_id' => $galeri->id,
                    'file' => $photoPath,
                    'Judul' => $record->judul,
                ]);
            }
        }

        return $record;
    }
}
