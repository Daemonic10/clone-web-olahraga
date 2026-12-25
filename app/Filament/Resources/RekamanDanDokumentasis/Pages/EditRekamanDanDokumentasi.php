<?php

namespace App\Filament\Resources\RekamanDanDokumentasis\Pages;

use App\Filament\Resources\RekamanDanDokumentasis\RekamanDanDokumentasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRekamanDanDokumentasi extends EditRecord
{
    protected static string $resource = RekamanDanDokumentasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
