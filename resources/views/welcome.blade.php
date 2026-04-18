<x-layouts.app>
    <div class="text-center px-6 max-w-2xl mx-auto" x-data="{ hovered: false }">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-zinc-100 border border-zinc-200 text-xs font-semibold uppercase tracking-widest text-zinc-500 mb-8 animate-pulse">
            <span class="w-2 h-2 rounded-full bg-green-500"></span>
            System Online
        </div>

        <h1 class="text-5xl md:text-7xl font-black tracking-tighter leading-tight mb-6">
            THE <span class="text-transparent bg-clip-text bg-gradient-to-r from-zinc-400 to-zinc-900">ARCHIVE</span> 001
        </h1>
        
        <p class="text-zinc-500 text-lg md:text-xl mb-12 font-light">
            Edisi terbatas. 500 pasang di seluruh dunia. Dapatkan posisi antrian Anda sekarang sebelum akses ditutup secara permanen.
        </p>

        <a href="{{ route('join') }}" 
           @mouseenter="hovered = true" 
           @mouseleave="hovered = false"
           class="relative inline-flex group">
            <div class="absolute transition-all duration-1000 opacity-70 -inset-px bg-gradient-to-r from-[#44BCFF] via-[#FF44EC] to-[#FF675E] rounded-xl blur-lg group-hover:opacity-100 group-hover:-inset-1 group-hover:duration-200 animate-tilt"></div>
            <button class="relative inline-flex items-center justify-center px-10 py-5 text-lg font-bold text-white transition-all duration-200 bg-zinc-900 font-sans uppercase tracking-widest rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-zinc-900">
                Join The Drop
                <svg x-show="hovered" x-transition class="w-5 h-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </a>
    </div>
</x-layouts.app>