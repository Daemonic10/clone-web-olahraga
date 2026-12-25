<?php

namespace App\Filament\Resources\RekamanDanDokumentasis;

use App\Filament\Resources\RekamanDanDokumentasis\Pages\CreateRekamanDanDokumentasi;
use App\Filament\Resources\RekamanDanDokumentasis\Pages\EditRekamanDanDokumentasi;
use App\Filament\Resources\RekamanDanDokumentasis\Pages\ListRekamanDanDokumentasis;
use App\Filament\Resources\RekamanDanDokumentasis\Schemas\RekamanDanDokumentasiForm;
use App\Filament\Resources\RekamanDanDokumentasis\Tables\RekamanDanDokumentasisTable;
use App\Models\RekamanDanDokumentasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RekamanDanDokumentasiResource extends Resource
{
    protected static ?string $model = RekamanDanDokumentasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'rekaman_dan_dokumentasis';

    public static function form(Schema $schema): Schema
    {
        return RekamanDanDokumentasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RekamanDanDokumentasisTable::configure($table);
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
            'index' => ListRekamanDanDokumentasis::route('/'),
            'create' => CreateRekamanDanDokumentasi::route('/create'),
            'edit' => EditRekamanDanDokumentasi::route('/{record}/edit'),
        ];
    }
}
