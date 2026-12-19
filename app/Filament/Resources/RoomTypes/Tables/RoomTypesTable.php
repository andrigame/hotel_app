<?php

namespace App\Filament\Resources\RoomTypes\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoomTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->imageHeight(48)
                    ->imageWidth(72),
                TextColumn::make('nama')
                    ->label('Tipe kamar')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kapasitas')
                    ->label('Kapasitas')
                    ->suffix(' orang')
                    ->sortable(),
                TextColumn::make('harga_dasar')
                    ->label('Harga dasar')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('fasilitas')
                    ->badge()
                    ->separator(',')
                    ->limitList(3),
                TextColumn::make('rooms_count')
                    ->label('Kamar terdaftar')
                    ->counts('rooms')
                    ->formatStateUsing(fn ($state, $record) => $state.' / '.$record->jumlah_unit),
            ])
            ->recordActions([
                EditAction::make(),
                // Kamar memakai restrictOnDelete, jadi tipe yang masih punya kamar tidak boleh dihapus.
                DeleteAction::make()
                    ->disabled(fn ($record) => $record->rooms_count > 0)
                    ->tooltip(fn ($record) => $record->rooms_count > 0 ? 'Hapus atau pindahkan kamar terkait dahulu' : null),
            ])
            ->defaultSort('nama');
    }
}
