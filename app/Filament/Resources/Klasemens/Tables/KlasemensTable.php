<?php

namespace App\Filament\Resources\Klasemens\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KlasemensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('emas', 'desc')
            ->columns([
                TextColumn::make('timPeserta.nama_tim_peserta')->label('Tim / Peserta')->searchable()->sortable(),

                TextColumn::make('emas')->label('Emas')->badge()->color('warning')->sortable(),

                TextColumn::make('perak')->label('Perak')->badge()->color('gray')->sortable(),

                TextColumn::make('perunggu')->label('Perunggu')->badge()->color('danger')->sortable(),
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
