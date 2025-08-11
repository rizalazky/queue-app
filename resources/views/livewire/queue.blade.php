<div class="min-h-screen p-6 bg-gray-50" wire:poll='loadPage'>
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-3xl font-bold mb-6">Services</h1>
        <button 
            class=" hover:bg-gray-200 px-4 py-2 rounded-lg flex items-center gap-2"
            onclick="toggleFullscreen()">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6M4 4v6M20 4h-6M20 4v6M4 20h6M4 20v-6M20 20h-6M20 20v-6"/>
            </svg>
        </button>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 auto-rows-fr">
        @foreach ($services as $service)
            @php
                $isActive = !$service->counters->isEmpty();
            @endphp

            <div 
                wire:click="{{ $isActive ? "take($service->id)" : '' }}"
                class="cursor-pointer rounded-xl shadow-sm border overflow-hidden transition-transform transform 
                    {{ $isActive 
                        ? 'bg-green-100 text-green-700 border-green-300 hover:scale-105 hover:shadow-lg' 
                        : 'bg-red-100 text-red-700 border-red-300 opacity-75 pointer-events-none' }}"
            >
                <div class="flex flex-col items-center justify-center h-full p-6 aspect-square">
                    <h2 class="text-xl font-bold text-center">{{ $service->name }}</h2>

                    @unless($isActive)
                        <p class="text-sm italic mt-2">No active counter</p>
                    @endunless
                </div>
            </div>
        @endforeach
    </div>
</div>

<script defer>
    document.addEventListener('DOMContentLoaded', function() {
        qz.security.setCertificatePromise(function(resolve, reject) {
            // Certificate untuk QZ, sementara allow semua
            resolve();
        });
    
        qz.security.setSignaturePromise(function(toSign) {
            return function(resolve, reject) {
                resolve(); // Nonaktifkan tanda tangan sementara
            };
        });
    
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    alert(`Gagal masuk fullscreen: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        }
    
        function printQueue(queueNumber){
            console.log('queueNumber', queueNumber);
            qz.websocket.connect().then(function() {
                return qz.printers.find("Microsoft Print to PDF");
            }).then(function(printer) {
                console.log('PRINTER', printer)
                var config = qz.configs.create(printer);
                // var data = [
                //     '\x1B' + '\x40',               // Reset printer
                //     '=== QUEUE ===\n',
                //     'Date: ' + new Date().toLocaleDateString() + '\n',
                //     'Queue: ' + queueNumber + '\n',
                //     '\n\n\n\n',
                //     '\x1D' + '\x56' + '\x41' + '\x10' // Cut paper
                // ];
                // var data = [
                //     "=== QUEUE ===\n",
                //     "Date: " + new Date().toLocaleDateString() + "\n",
                //     "Queue: " + queueNumber + "\n",
                //     "\n\n\n"
                // ];
                // return qz.print(config, data);
                var html = `
                    <h2>=== QUEUE ===</h2>
                    <p>Date: ${new Date().toLocaleDateString()}</p>
                    <p>Queue: ${queueNumber}</p>
                `;

                return qz.print(config, [{ type: 'html', format: 'plain', data: html }]);
            }).catch(function(e) {
                console.error(e);
            });
        }
    
        document.addEventListener('livewire:init', () => {
            Livewire.on('print-queue', (data) => {
                printQueue(data.queueNumber)
            })
        });
    });
</script>