<?php

namespace App\Filament\Admin\Resources\JadwalPerkuliahanResource\Pages;

use App\Filament\Admin\Resources\JadwalPerkuliahanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJadwalPerkuliahan extends EditRecord
{
    protected static string $resource = JadwalPerkuliahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
