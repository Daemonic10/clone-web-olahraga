<?php

namespace App\Filament\Resources\CabangLombas\Pages;

use App\Filament\Resources\CabangLombas\CabangLombaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCabangLomba extends EditRecord
{
    protected static string $resource = CabangLombaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
