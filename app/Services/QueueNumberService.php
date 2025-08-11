<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Service;

class QueueNumberService
{
    public static function generate(Service $service): string
    {
        $lastQueue = Queue::where('service_id', $service->id)
            ->whereDate('created_at', today())
            ->orderBy('number', 'desc')
            ->first();

        $lastNumber = $lastQueue
            ? intval(substr($lastQueue->number, strlen($service->prefix)))
            : 0;

        $nextNumber = $lastNumber + 1;
        return $service->prefix . str_pad($nextNumber, $service->number_length, '0', STR_PAD_LEFT);
    }
}
