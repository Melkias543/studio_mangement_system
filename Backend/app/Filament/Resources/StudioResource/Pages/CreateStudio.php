<?php

namespace App\Filament\Resources\StudioResource\Pages;

use App\Filament\Resources\StudioResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStudio extends CreateRecord
{
    protected static string $resource = StudioResource::class;
       protected function getRedirectUrl(): string
    {
        // Redirect to the resource index (list) page after creation
        return $this->getResource()::getUrl('index');
    }
}
