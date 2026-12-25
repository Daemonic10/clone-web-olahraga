<?php

namespace App\Filament\Resources\Klasemens;

use App\Filament\Resources\Klasemens\Pages\CreateKlasemen;
use App\Filament\Resources\Klasemens\Pages\EditKlasemen;
use App\Filament\Resources\Klasemens\Pages\ListKlasemens;
use App\Filament\Resources\Klasemens\Schemas\KlasemenForm;
use App\Filament\Resources\Klasemens\Tables\KlasemensTable;
use App\Models\Klasemen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KlasemenResource extends Resource
{
    protected static ?string $model = Klasemen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'klasemens';

    public static function form(Schema $schema): Schema
    {
        return KlasemenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KlasemensTable::configure($table);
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
            'index' => ListKlasemens::route('/'),
            'create' => CreateKlasemen::route('/create'),
            'edit' => EditKlasemen::route('/{record}/edit'),
        ];
    }
}
