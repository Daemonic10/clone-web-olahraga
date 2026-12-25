<?php

namespace App\Filament\Resources\Pertandingans\Pages;

use App\Filament\Resources\Pertandingans\PertandinganResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPertandingan extends EditRecord
{
    protected static string $resource = PertandinganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
