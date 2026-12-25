<?php

namespace App\Filament\Resources\RekamanDanDokumentasis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RekamanDanDokumentasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_media')->label('Judul Media')->searchable()->sortable(),

                TextColumn::make('cabangLomba.nama_cabang')->label('Cabang Lomba')->searchable()->sortable(),

                TextColumn::make('pertandingan.lokasi_lapangan')->label('Pertandingan')->placeholder('-')->searchable(),

                TextColumn::make('jenis_media')->label('Jenis Media')->badge()->sortable(),

                TextColumn::make('tanggal_media')->label('Tanggal')->date('d M Y')->sortable(),

                TextColumn::make('url_media')->label('URL Media')->limit(35)->toggleable(),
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
