<?php

namespace App\Filament\Admin\Resources\JadwalPerkuliahanResource\Pages;

use App\Filament\Admin\Resources\JadwalPerkuliahanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJadwalPerkuliahans extends ListRecords
{
    protected static string $resource = JadwalPerkuliahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
