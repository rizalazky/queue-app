<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Queue;
use App\Models\Counter;
use Illuminate\Support\Facades\Auth;
use Filament\Forms;
use Filament\Notifications\Notification;

class CounterCall extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static string $view = 'filament.pages.counter-call';

    public $counters;
    public $activeCounter;
    public $currentQueue;
    public $nextQueues;
    public $skippedQueues;
    public bool $isAnnouncing = false;

    public function mount(): void
    {
        $role = Auth::user()->role;
        
        $this->counters = Counter::get();
        if($role !== 'admin'){
            $this->counters = Counter::where('user_id', Auth::id())->get();
        }


        if (!$this->counters) {
            abort(403, 'No counter assigned.');
        }

        $this->activeCounter = $this->counters->first();

        $this->loadQueues();
    }

    public function loadQueues(): void
    {
        // dd(today());
        $this->currentQueue = Queue::where('service_id', $this->activeCounter->service_id)
            ->where('status', 'called')
            ->where('counter_id', $this->activeCounter->id)
            ->whereDate('created_at', today())
            ->latest()
            ->first();

        $this->nextQueues = Queue::where('service_id', $this->activeCounter->service_id)
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('updated_at')
            ->take(5)
            ->get();

        $this->skippedQueues = Queue::where('service_id', $this->activeCounter->service_id)
            ->where('status', 'canceled')
            ->whereDate('created_at', today())
            ->orderBy('updated_at')
            ->take(5)
            ->get();
        
    }

    public function markAsNext(int $queueId): void
    {
        $queue = Queue::where('id', $queueId)
            // ->where('status', 'waiting')
            // ->where('counter_id', $this->activeCounterId)
            ->first();

        $queue->update([
            'status' => 'waiting',
            'called_at' => now(),
            'counter_id' => null
        ]);

        $this->loadQueues();

        $this->dispatch('notify', type: 'success', message: "Queue {$queue->number} is now being Queued.");
    }

    public function callSpecific(int $queueId): void
    {
        if ($this->currentQueue) {
            $this->dispatch('notify', type: 'warning', message: 'Finish the current queue first.');
            return;
        }

        $queue = Queue::where('id', $queueId)
            // ->where('status', 'waiting')
            // ->where('counter_id', $this->activeCounterId)
            ->first();

        if (! $queue) {
            $this->dispatch('notify', type: 'error', message: 'Queue not found or already handled.');
            return;
        }

        $queue->update([
            'status' => 'called',
            'called_at' => now(),
            'counter_id' => $this->activeCounter->id,
        ]);

        $this->loadQueues();
        $this->playAnnouncement();

        $this->dispatch('notify', type: 'success', message: "Queue {$queue->number} is now being called.");
    }

    public function markDone(): void
    {
        if ($this->currentQueue) {
            $this->currentQueue->update(['status' => 'completed']);
            $this->currentQueue = null;
        }
    }

    public function toggleCounterStatus():void
    {
        $counter = Counter::find($this->activeCounter->id);
        $counter->is_active = !$counter->is_active;
        $counter->save();
        $this->activeCounter = $counter;
    }

    public function skipQueue(): void
    {
        if ($this->currentQueue) {
            $this->currentQueue->update(['status' => 'canceled']);
            $this->currentQueue = null;
        }
        $this->loadQueues();
    }

    public function updateActiveCounter(int $counterId) : void
    {
        $counter = Counter::find($counterId);
        $this->activeCounter = $counter;
        $this->loadQueues();
    }

    public function playAnnouncement(): void
    {
        $queue = $this->currentQueue;

        if (! $queue) {
            $this->dispatch('notify', type: 'error', message: 'Queue not found.');
            return;
        }
        $this->isAnnouncing = true;
        // Dispatch event ke front-end untuk mainkan audio
        $this->dispatch('play-audio', queueNumber: $queue->number, counterName: $this->activeCounter->name);
        // Livewire->dispatchTo('queue-display','play-audio', queueNumber: $queue->number, counterName: $this->activeCounter->name);
        $this->isAnnouncing = false;

        $this->dispatch('notify', type: 'success', message: "Playing announcement for Queue {$queue->number}.");
    }

}
