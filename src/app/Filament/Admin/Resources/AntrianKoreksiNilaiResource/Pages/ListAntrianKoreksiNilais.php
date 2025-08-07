<?php

namespace App\Filament\Admin\Resources\AntrianKoreksiNilaiResource\Pages;

use App\Filament\Admin\Resources\AntrianKoreksiNilaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAntrianKoreksiNilais extends ListRecords
{
    protected static string $resource = AntrianKoreksiNilaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
