<?php

namespace App\Filament\Resources\CabangLombas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CabangLombaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_cabang')->label('Nama Cabang')->required()->maxLength(100),

                Select::make('kategori_besar')->label('Kategori Besar')
                    ->options([
                        'Olahraga' => 'Olahraga',
                        'Seni' => 'Seni',
                    ])->required(),

                Textarea::make('keterangan')->label('Keterangan')->rows(3)->columnSpanFull(),
            ]);
    }
}
