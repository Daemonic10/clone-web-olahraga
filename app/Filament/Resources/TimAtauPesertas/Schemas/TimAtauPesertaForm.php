<?php

namespace App\Filament\Resources\TimAtauPesertas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TimAtauPesertaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cabang_id')
                    ->label('Cabang Lomba')
                    ->relationship(name: 'cabangLomba', titleAttribute: 'nama_cabang')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama_tim_peserta')
                    ->label('Nama Tim / Peserta')
                    ->required()
                    ->maxLength(150),

                TextInput::make('asal_unit_daerah')
                    ->label('Asal Unit / Daerah')
                    ->maxLength(150),
            ]);
    }
}
