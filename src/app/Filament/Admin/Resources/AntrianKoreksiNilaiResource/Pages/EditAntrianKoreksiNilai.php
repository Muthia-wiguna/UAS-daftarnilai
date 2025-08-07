<?php

namespace App\Filament\Admin\Resources\AntrianKoreksiNilaiResource\Pages;

use App\Filament\Admin\Resources\AntrianKoreksiNilaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAntrianKoreksiNilai extends EditRecord
{
    protected static string $resource = AntrianKoreksiNilaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
