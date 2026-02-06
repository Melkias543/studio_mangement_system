<?php

namespace App\Filament\Resources\EquipmentResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\EquipmentResource;

class CreateEquipment extends CreateRecord
{
    protected static string $resource = EquipmentResource::class;
       protected function getRedirectUrl(): string
    {
        // Redirect to the resource index (list) page after creation
        return $this->getResource()::getUrl('index');
    }
    
 public function save(): void
    {
        // ...

        Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();
    }
   
}
