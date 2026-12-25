<?php

namespace App\Filament\Resources\TimAtauPesertas\Pages;

use App\Filament\Resources\TimAtauPesertas\TimAtauPesertaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTimAtauPeserta extends EditRecord
{
    protected static string $resource = TimAtauPesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
