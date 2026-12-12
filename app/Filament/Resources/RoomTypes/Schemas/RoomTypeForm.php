<?php

namespace App\Filament\Resources\RoomTypes\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;

class RoomTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Tipe Kamar')
                    ->required()
                    ->maxLength(50)
                    ->placeholder('Contoh: Deluxe Room'),

                TextInput::make('kapasitas')
                    ->label('Kapasitas Tamu')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->suffix('Orang'),

                TextInput::make('harga_dasar')
                    ->label('Harga Dasar')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->prefix('Rp'),

                TextInput::make('jumlah_unit')
                    ->label('Jumlah Unit Kamar')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->suffix('Unit'),

                Textarea::make('deskripsi')
                    ->label('Deskripsi Kamar')
                    ->rows(4)
                    ->nullable()
                    ->columnSpanFull(),

                Textarea::make('fasilitas')
                    ->label('Fasilitas Kamar')
                    ->rows(3)
                    ->nullable()
                    ->placeholder('Contoh: AC, WiFi, TV, Air Panas')
                    ->columnSpanFull(),

                FileUpload::make('foto')
                    ->label('Foto Tipe Kamar')
                    ->image()
                    ->disk('public')
                    ->directory('room-types')
                    ->visibility('public')
                    ->imageEditor()
                    ->maxSize(2048)
                    ->nullable()
                    ->columnSpanFull(),

        ]);
    }
}
