<?php

namespace App\Filament\Resources\Pertandingans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PertandingansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cabangLomba.nama_cabang')->label('Cabang Lomba')->searchable()->sortable(),

                TextColumn::make('timA.nama_tim_peserta')->label('Tim / Peserta A')->searchable(),

                TextColumn::make('timB.nama_tim_peserta')->label('Tim / Peserta B')->placeholder('-')->searchable(),

                TextColumn::make('tanggal_tanding')->label('Jadwal')->dateTime('d M Y H:i')->sortable(),

                TextColumn::make('status_lomba')->label('Status')->badge()->sortable(),
            ])->filters([
                SelectFilter::make('cabang_id')->label('Filter Cabang')->relationship('cabangLomba', 'nama_cabang'),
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
