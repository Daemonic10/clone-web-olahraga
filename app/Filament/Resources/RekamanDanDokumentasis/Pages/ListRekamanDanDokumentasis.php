<?php

namespace App\Filament\Resources\RekamanDanDokumentasis\Pages;

use App\Filament\Resources\RekamanDanDokumentasis\RekamanDanDokumentasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRekamanDanDokumentasis extends ListRecords
{
    protected static string $resource = RekamanDanDokumentasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
