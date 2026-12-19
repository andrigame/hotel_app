<?php

namespace App\Filament\Resources\Rooms\Tables;

use App\Models\Room;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RoomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('roomType')
                ->withExists(['bookings as terisi' => fn ($q) => $q->where('status', 'check_in')]))
            ->columns([
                TextColumn::make('nomor_kamar')
                    ->label('Nomor kamar')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roomType.nama')
                    ->label('Tipe kamar')
                    ->sortable(),
                TextColumn::make('lantai')
                    ->label('Lantai')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (Room $record) => match (true) {
                        $record->status === 'perawatan' => 'Perawatan',
                        (bool) $record->terisi => 'Terisi',
                        default => 'Tersedia',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Perawatan' => 'warning',
                        'Terisi' => 'danger',
                        default => 'success',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status kamar')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'perawatan' => 'Perawatan',
                    ]),
                SelectFilter::make('room_type_id')
                    ->label('Tipe kamar')
                    ->relationship('roomType', 'nama'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('nomor_kamar');
    }
}
