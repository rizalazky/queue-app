<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\Queue as QueueModel;
use App\Services\QueueNumberService;
use Livewire\Component;

class Queue extends Component
{
    public $services;

    public function mount()
    {
        $this->loadPage();
    }

    public function loadPage(){
        $this->services = Service::with(['counters' => function ($query) {
            $query->where('is_active', true);
        }])
        ->where('is_active', true)
        ->get();
    }

    public function take($serviceId)
    {
        $service = Service::findOrFail($serviceId);

        $nextNumber = QueueNumberService::generate($service);

        // Buat antrian baru
        // $queue = QueueModel::create([
        //     'number' => $nextNumber,
        //     'service_id' => $service->id,
        //     'status' => 'waiting',
        //     'counter_id' => null, // Belum dipanggil
        // ]);

        $this->dispatch('print-queue', queueNumber : $nextNumber);
        // $this->dispatch('play-audio', queueNumber: $queue->number)

        // session()->flash('success', "Queue taken! Your number: {$queue->number}");
    }

    public function render()
    {
        return view('livewire.queue');
    }
}
