<?php

namespace App\Filament\Resources\Klasemens\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KlasemenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tim_peserta_id')->label('Tim / Peserta')->relationship(name: 'timPeserta', titleAttribute: 'nama_tim_peserta')->searchable()->preload()->required(),

                TextInput::make('emas')->label('Emas')->numeric()->default(0)->minValue(0)->required(),

                TextInput::make('perak')->label('Perak')->numeric()->default(0)->minValue(0)->required(),

                TextInput::make('perunggu')->label('Perunggu')->numeric()->default(0)->minValue(0)->required(),
            ]);
    }
}
