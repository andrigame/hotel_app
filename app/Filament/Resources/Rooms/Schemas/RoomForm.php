<?php

namespace App\Filament\Resources\Rooms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kamar')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('room_type_id')
                            ->label('Tipe kamar')
                            ->relationship('roomType', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('nomor_kamar')
                            ->label('Nomor kamar')
                            ->required()
                            ->maxLength(10)
                            ->unique(ignoreRecord: true),
                        TextInput::make('lantai')
                            ->label('Lantai')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        Select::make('status')
                            ->label('Status kamar')
                            ->options([
                                'tersedia' => 'Tersedia',
                                'perawatan' => 'Perawatan',
                            ])
                            ->default('tersedia')
                            ->required()
                            ->helperText('Status "Terisi" dan reservasi dihitung otomatis dari data booking.'),
                    ]),
            ]);
    }
}
