<?php

namespace App\Filament\Resources\TimAtauPesertas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TimAtauPesertasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cabangLomba.nama_cabang')
                    ->label('Cabang Lomba')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_tim_peserta')
                    ->label('Nama Tim / Peserta')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('asal_unit_daerah')
                    ->label('Asal Unit / Daerah')
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('cabang_id')
                    ->label('Filter Cabang')
                    ->relationship('cabangLomba', 'nama_cabang'),
            ])
            ->recordActions([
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
