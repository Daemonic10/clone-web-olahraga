<?php

namespace App\Filament\Resources\Pertandingans\Pages;

use App\Filament\Resources\Pertandingans\PertandinganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPertandingans extends ListRecords
{
    protected static string $resource = PertandinganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
