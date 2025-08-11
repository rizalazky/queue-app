<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Service;

class QueueDisplay extends Component
{
    public $services;

    public function mount()
    {
        $this->loadData();
    }

     public function loadData()
    {
        $this->services = Service::with(['counters.queues' => function($q) {
            $q->where('status','called')
              ->latest('called_at')
              ->limit(1);
        }])->where('is_active',true)->get();
    }

    public function render()
    {
        return view('livewire.queue-display');
    }
}
