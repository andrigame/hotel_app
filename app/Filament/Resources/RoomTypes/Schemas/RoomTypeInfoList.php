<?php

namespace App\Filament\Resources\RoomTypes\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Tipe Kamar')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('foto')
                            ->label('Foto Kamar')
                            ->disk('public')
                            ->columnSpanFull(),

                        TextEntry::make('nama')
                            ->label('Nama Tipe Kamar'),

                        TextEntry::make('kapasitas')
                            ->label('Kapasitas')
                            ->suffix(' Orang'),

                        TextEntry::make('harga_dasar')
                            ->label('Harga Dasar')
                            ->formatStateUsing(
                                fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                            ),

                        TextEntry::make('jumlah_unit')
                            ->label('Jumlah Unit')
                            ->suffix(' Unit'),

                        TextEntry::make('fasilitas')
                            ->label('Fasilitas')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
