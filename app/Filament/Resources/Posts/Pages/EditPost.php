<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Galeri;
use App\Models\Foto;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Extract photos before updating the post
        $photos = $data['photos'] ?? [];
        unset($data['photos']);

        $record->update($data);

        // Save new uploaded photos
        if (!empty($photos)) {
            $galeri = Galeri::firstOrCreate(
                ['post_id' => $record->id],
                ['position' => 1, 'status' => 'active']
            );

            foreach ($photos as $photoPath) {
                Foto::firstOrCreate(
                    ['galeri_id' => $galeri->id, 'file' => $photoPath],
                    ['Judul' => $record->judul]
                );
            }
        }

        return $record;
    }
}
