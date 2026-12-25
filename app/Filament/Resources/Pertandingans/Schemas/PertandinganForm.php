<?php

namespace App\Filament\Resources\Pertandingans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PertandinganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cabang_id')->label('Cabang Lomba')->relationship(name: 'cabangLomba', titleAttribute: 'nama_cabang')->searchable()->preload()->required(),

                Select::make('tim_a_id')->label('Tim / Peserta A')->relationship(name: 'timA', titleAttribute: 'nama_tim_peserta')->searchable()->preload()->required(),

                Select::make('tim_b_id')->label('Tim / Peserta B')->relationship(name: 'timB', titleAttribute: 'nama_tim_peserta')->searchable()->preload(),

                DateTimePicker::make('tanggal_tanding')->label('Tanggal & Jam Tanding')->required(),

                TextInput::make('lokasi_lapangan')->label('Lokasi / Lapangan')->maxLength(150),

                TextInput::make('skor_a')->label('Skor A')->numeric()->default(0),

                TextInput::make('skor_b')->label('Skor B')->numeric()->default(0),

                Select::make('status_lomba')->label('Status Lomba')
                    ->options([
                        'Terjadwal' => 'Terjadwal',
                        'Berlangsung' => 'Berlangsung',
                        'Selesai' => 'Selesai',
                    ])->default('Terjadwal')->required(),
            ]);
    }
}
