<?php

namespace App\Filament\Resources\TimAtauPesertas;

use App\Filament\Resources\TimAtauPesertas\Pages\CreateTimAtauPeserta;
use App\Filament\Resources\TimAtauPesertas\Pages\EditTimAtauPeserta;
use App\Filament\Resources\TimAtauPesertas\Pages\ListTimAtauPesertas;
use App\Filament\Resources\TimAtauPesertas\Schemas\TimAtauPesertaForm;
use App\Filament\Resources\TimAtauPesertas\Tables\TimAtauPesertasTable;
use App\Models\TimAtauPeserta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TimAtauPesertaResource extends Resource
{
    protected static ?string $model = TimAtauPeserta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_tim_atau_pesertas';

    public static function form(Schema $schema): Schema
    {
        return TimAtauPesertaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TimAtauPesertasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTimAtauPesertas::route('/'),
            'create' => CreateTimAtauPeserta::route('/create'),
            'edit' => EditTimAtauPeserta::route('/{record}/edit'),
        ];
    }
}
