<?php

namespace App\Filament\Resources\Klasemens\Pages;

use App\Filament\Resources\Klasemens\KlasemenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKlasemens extends ListRecords
{
    protected static string $resource = KlasemenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
