<x-filament::page>
    <div wire:poll.2s="loadQueues" class='flex flex-col gap-8'>
        <div class="flex space-x-2 mb-6 justify-start gap-4">
            @foreach ($this->counters as $counter)
                <button
                    wire:click="updateActiveCounter({{ $counter->id }})"
                    wire:loading.attr="disabled"
                    class="px-6 py-3 rounded-md border text-sm font-medium
                        {{ $activeCounter->id === $counter->id ? 'bg-primary-600 text-white' : 'bg-white text-gray-700 border-gray-300' }}"
                >
                    {{ $counter->name }} ({{ $counter->service->name }})
                </button>
            @endforeach
        </div>

        <div class="flex justify-end">
            @if($activeCounter->is_active)
                <x-filament::button wire:click="toggleCounterStatus" :disabled="$this->currentQueue !== null" size='xl' color="danger">
                    Close Counter
                </x-filament::button>
            @else
                <x-filament::button wire:click="toggleCounterStatus" size='xl' color="success">
                    Open Counter
                </x-filament::button>
            @endif
        </div>
        <div class="text-center shadow-lg rounded-lg bg-white px-6 py-4 space-y-4">
            

            <h3 class="text-lg font-semibold mb-2">Called Queue</h3>


            @if ($this->currentQueue)
                
                <x-filament::button icon="heroicon-o-megaphone" wire:click="playAnnouncement" :disabled="$isAnnouncing" size='xl' >
                    
                </x-filament::button>
                <div class=" font-bold text-primary" style="font-size:xx-large;">
                    {{ $this->currentQueue->number }} | ANOU {{$isAnnouncing}}
                </div>
                <div class="flex gap-4 justify-center items-center">
                    <x-filament::button wire:click="markDone" size='xl' color="success">
                        Done
                    </x-filament::button>
                    <x-filament::button wire:click="skipQueue" size='xl' color="warning">
                        Skip
                    </x-filament::button>
                </div>
            @else
                <div class="text-gray-500">No queue is currently called</div>
            @endif

            @if ($this->currentQueue !== null)
                <p class="text-sm text-red-500 mt-2">
                    Finish or skip the current queue before calling the next one.
                </p>
            @endif
        </div>

        <div class="flex items-stretch self-auto h-full gap-4 items-start">
            <div class="mt-10 text-left flex-1 bg-white px-6 py-4 rounded-lg shadow-lg">
                <h3 class="text-lg font-semibold mb-2">Next Queues</h3>
        
                @if ($nextQueues->isEmpty())
                    <p class="font-medium text-gray-500 p-4 bg-gray-100 rounded-md flex justify-between items-center">No more queues waiting.</p>
                @else
                    <ul class="space-y-2">
                        @foreach ($nextQueues as $queue)
                            <li class="p-3 bg-gray-100 rounded-md flex justify-between items-center">
                                <div>
                                    <span class="font-medium text-primary">{{ $queue->number }}</span>
                                    <span class="text-sm text-gray-500 ml-2">{{ $queue->created_at->format('H:i') }}</span>
                                </div>
                                <x-filament::button
                                    wire:click="callSpecific({{ $queue->id }})"
                                    color="primary"
                                    size="md"
                                    :disabled="$this->currentQueue !== null || !$this->activeCounter?->is_active"
                                >
                                    Call
                                </x-filament::button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        
            <div class="mt-10 text-left flex-1 bg-white px-6 py-4 rounded-lg shadow-lg">
                <h3 class="text-lg font-semibold mb-2">Skipped Queues</h3>
        
                @if ($skippedQueues->isEmpty())
                    <p class="font-medium text-gray-500 p-3 bg-gray-100 rounded-md flex justify-between items-center">
                        No skipped queues.
                    </p>
                @else
                    <ul class="space-y-2">
                        @foreach ($skippedQueues as $queue)
                            <li class="p-3 bg-gray-100 rounded-md flex justify-between items-center">
                                <div>
                                    <span class="font-medium text-primary">{{ $queue->number }}</span>
                                    <span class="text-sm text-gray-500 ml-2">{{ $queue->created_at->format('H:i') }}</span>
                                </div>
                                <x-filament::button
                                    wire:click="markAsNext({{ $queue->id }})"
                                    color="primary"
                                    size="md"
                                >
                                    Mark as Next
                                </x-filament::button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('play-audio', (data) => {
                // let audio = new Audio(`/sounds/call.mp3`);
                // audio.play();
                
                // Kalau mau text-to-speech queue number
                if ('speechSynthesis' in window) {
                    let msg = new SpeechSynthesisUtterance(`Nomor antrian ${data.queueNumber}, silakan menuju loket ${data.counterName}`);
                    msg.lang = 'id-ID';
                    msg.onend = function() {
                        
                    };
                    speechSynthesis.speak(msg);
                }
            });
        });
    </script>
</x-filament::page>
