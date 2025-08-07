<?php

namespace App\Filament\Admin\Resources\RujukanAkademikResource\Pages;

use App\Filament\Admin\Resources\RujukanAkademikResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRujukanAkademiks extends ListRecords
{
    protected static string $resource = RujukanAkademikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
