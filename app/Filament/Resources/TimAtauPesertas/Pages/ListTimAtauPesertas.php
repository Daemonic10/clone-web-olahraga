<?php

namespace App\Filament\Resources\TimAtauPesertas\Pages;

use App\Filament\Resources\TimAtauPesertas\TimAtauPesertaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTimAtauPesertas extends ListRecords
{
    protected static string $resource = TimAtauPesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
