<?php

namespace App\Filament\Resources\CabangLombas;

use App\Filament\Resources\CabangLombas\Pages\CreateCabangLomba;
use App\Filament\Resources\CabangLombas\Pages\EditCabangLomba;
use App\Filament\Resources\CabangLombas\Pages\ListCabangLombas;
use App\Filament\Resources\CabangLombas\Schemas\CabangLombaForm;
use App\Filament\Resources\CabangLombas\Tables\CabangLombasTable;
use App\Models\CabangLomba;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CabangLombaResource extends Resource
{
    protected static ?string $model = CabangLomba::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_cabang';

    public static function form(Schema $schema): Schema
    {
        return CabangLombaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CabangLombasTable::configure($table);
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
            'index' => ListCabangLombas::route('/'),
            'create' => CreateCabangLomba::route('/create'),
            'edit' => EditCabangLomba::route('/{record}/edit'),
        ];
    }
}
