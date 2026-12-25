<?php

namespace App\Filament\Resources\RekamanDanDokumentasis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RekamanDanDokumentasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cabang_id')->label('Cabang Lomba')->relationship(name: 'cabangLomba', titleAttribute: 'nama_cabang')->searchable()->preload()->required(),

                Select::make('pertandingan_id')->label('Pertandingan')->relationship(name: 'pertandingan', titleAttribute: 'lokasi_lapangan')->searchable()->preload(),

                Select::make('jenis_media')->label('Jenis Media')
                    ->options([
                        'Video Siaran Ulang' => 'Video Siaran Ulang',
                        'Album Foto' => 'Album Foto',
                    ])->required(),

                TextInput::make('judul_media')->label('Judul Media')->required()->maxLength(200),

                DatePicker::make('tanggal_media')->label('Tanggal Media'),

                TextInput::make('url_media')->label('URL Media')->required()->maxLength(500),

                TextInput::make('url_thumbnail')->label('URL Thumbnail')->maxLength(500),
            ]);
    }
}
