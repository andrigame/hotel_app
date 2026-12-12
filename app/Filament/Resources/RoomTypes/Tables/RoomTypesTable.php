<?php

namespace App\Filament\Resources\RoomTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class RoomTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->square(),

                // Nama Tipe Kamar
                TextColumn::make('nama')
                    ->label('Nama Tipe Kamar')
                    ->searchable()
                    ->sortable(),

                // Kapasitas
                TextColumn::make('kapasitas')
                    ->label('Kapasitas')
                    ->suffix(' Orang')
                    ->sortable(),

                // Harga Dasar
                TextColumn::make('harga_dasar')
                    ->label('Harga Dasar')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->sortable(),

                // Jumlah Unit
                TextColumn::make('jumlah_unit')
                    ->label('Jumlah Unit')
                    ->suffix(' Unit')
                    ->sortable(),

                // Fasilitas
                TextColumn::make('fasilitas')
                    ->label('Fasilitas')
                    ->limit(40)
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
