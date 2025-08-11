<?php

namespace App\Filament\Resources\QueueResource\Pages;

use App\Filament\Resources\QueueResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Service;
use App\Models\Queue;
use App\Services\QueueNumberService;

class CreateQueue extends CreateRecord
{
    protected static string $resource = QueueResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $service = Service::find($data['service_id']);

        $data['number'] = QueueNumberService::generate($service);
        
        return $data;
    }
}
