<?php

namespace App\Filament\Resources\Fotos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('galeri_id')
                  ->required()
                  ->relationship('galeri', 'id')
                  ->getOptionLabelFromRecordUsing(fn($record) => $record->post->judul ?? "Galeri #{$record->id}")
                  ->searchable()
                  ->preload(),
                FileUpload::make('file')
                    ->image()
                    ->disk('public')
                    ->directory('galeri-fotos')
                    ->required(),
                TextInput::make('judul'),
            ]);
    }
}
