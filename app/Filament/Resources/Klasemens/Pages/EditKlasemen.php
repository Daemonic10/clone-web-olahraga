<?php

namespace App\Filament\Resources\Klasemens\Pages;

use App\Filament\Resources\Klasemens\KlasemenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKlasemen extends EditRecord
{
    protected static string $resource = KlasemenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
