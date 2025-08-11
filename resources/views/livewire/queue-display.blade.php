<div class="h-screen bg-gray-900 text-white p-8" wire:poll="loadData">
    <!-- <h1 class="text-4xl font-bold mb-6 text-center">Queue Display</h1> -->
    <div class="flex justify-end">
        <button 
            class="hover:bg-gray-200 hover:text-black px-4 py-2 rounded-lg flex items-center gap-2"
            onclick="toggleFullscreen()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6M4 4v6M20 4h-6M20 4v6M4 20h6M4 20v-6M20 20h-6M20 20v-6"/>
            </svg>
        </button>
    </div>
    <div class="flex w-full gap-6">
        @foreach($services as $service)
        <div>
            <h2 class="text-2xl text-center mb-6 font-semibold mb-2">{{ $service->name }}</h2>
            <div class="flex flex-col gap-6">
                @foreach($service->counters as $counter)
                    @php
                        $latestQueue = $counter?->queues->first();
                    @endphp
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg text-center min-w-[300px]">
                        <p class="text-lg text-gray-400">{{ $counter?->name ?? '-' }}</p>
                        <p class="text-6xl font-bold mt-4 text-green-400">
                            {{ $latestQueue?->number ?? '-' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>
<script>
    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                alert(`Gagal masuk fullscreen: ${err.message}`);
            });
        } else {
            document.exitFullscreen();
        }
    }
</script>