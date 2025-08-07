<?php

namespace App\Filament\Admin\Resources\RujukanAkademikResource\Pages;

use App\Filament\Admin\Resources\RujukanAkademikResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRujukanAkademik extends EditRecord
{
    protected static string $resource = RujukanAkademikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
