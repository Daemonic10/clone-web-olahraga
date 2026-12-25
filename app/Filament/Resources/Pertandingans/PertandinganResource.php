<?php

namespace App\Filament\Resources\Pertandingans;

use App\Filament\Resources\Pertandingans\Pages\CreatePertandingan;
use App\Filament\Resources\Pertandingans\Pages\EditPertandingan;
use App\Filament\Resources\Pertandingans\Pages\ListPertandingans;
use App\Filament\Resources\Pertandingans\Schemas\PertandinganForm;
use App\Filament\Resources\Pertandingans\Tables\PertandingansTable;
use App\Models\Pertandingan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PertandinganResource extends Resource
{
    protected static ?string $model = Pertandingan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'pertandingans';

    public static function form(Schema $schema): Schema
    {
        return PertandinganForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PertandingansTable::configure($table);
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
            'index' => ListPertandingans::route('/'),
            'create' => CreatePertandingan::route('/create'),
            'edit' => EditPertandingan::route('/{record}/edit'),
        ];
    }
}
