<?php

namespace App\Filament\Resources\RoomTypes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Tipe Kamar')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama tipe')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('kapasitas')
                            ->label('Kapasitas (orang)')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        TextInput::make('harga_dasar')
                            ->label('Harga dasar per malam')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->required(),
                        TextInput::make('jumlah_unit')
                            ->label('Jumlah unit')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        Textarea::make('deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        TagsInput::make('fasilitas')
                            ->separator(',')
                            ->placeholder('Ketik fasilitas lalu tekan Enter')
                            ->helperText('Contoh: AC, WiFi, TV, Water Heater')
                            ->columnSpanFull(),
                    ]),
                Section::make('Foto Tipe Kamar')
                    ->description('Foto ini ditampilkan sebagai katalog tipe kamar.')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('foto')
                            ->label('Foto')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('room-types')
                            ->visibility('public')
                            ->maxSize(2048),
                    ]),
            ]);
    }
}
