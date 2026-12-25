<?php

namespace App\Filament\Resources\CabangLombas\Pages;

use App\Filament\Resources\CabangLombas\CabangLombaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCabangLombas extends ListRecords
{
    protected static string $resource = CabangLombaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
