<div wire:poll.2s="checkStatus" class="w-full max-w-xl mx-auto px-6">
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" 
         x-show="show" 
         x-transition:enter="transition ease-out duration-700" 
         x-transition:enter-start="opacity-0 translate-y-8" 
         x-transition:enter-end="opacity-100 translate-y-0"
         class="bg-white border border-zinc-200 rounded-3xl p-8 md:p-12 shadow-[0_8px_30px_rgb(0,0,0,0.04)] text-center relative overflow-hidden">
        
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-zinc-50 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <h2 class="text-sm font-bold uppercase tracking-widest text-zinc-400 mb-2">Waiting Room</h2>
            <p class="text-zinc-600 font-light mb-10 text-sm">Anda berada dalam antrian yang aman. Jangan *refresh* halaman ini.</p>

            <div class="flex flex-col items-center justify-center my-10">
                <span class="text-xs uppercase tracking-widest font-semibold text-zinc-400 mb-4">Posisi Anda</span>
                
                <div class="text-7xl md:text-8xl font-black tracking-tighter text-zinc-900 tabular-nums transition-all duration-500 ease-in-out"
                     wire:key="queue-{{ $position }}">
                    {{ $position > 0 ? number_format($position) : '...' }}
                </div>
            </div>

            <div class="w-full h-1.5 bg-zinc-100 rounded-full overflow-hidden mb-6">
                <div class="h-full bg-zinc-900 rounded-full w-full origin-left animate-[pulse_2s_ease-in-out_infinite]"></div>
            </div>

            <div class="flex justify-between items-center text-xs text-zinc-500 font-medium">
                <div class="flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-zinc-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-zinc-500"></span>
                    </span>
                    Live Sync
                </div>
                <div>
                    Total In Line: <span class="text-zinc-900 font-bold tabular-nums">{{ number_format($totalQueue) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>