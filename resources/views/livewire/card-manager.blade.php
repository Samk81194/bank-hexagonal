<div class="relative group perspective-1000">
    <div 
        class="w-full h-56 rounded-[2rem] p-8 text-white relative transition-all duration-700 transform-style-3d card-shadow overflow-hidden {{ $isActive ? $cardType : 'grayscale bg-card-black' }} {{ $isActive ? 'hover:scale-[1.02] cursor-default' : 'cursor-pointer' }}"
        wire:click="toggle"
    >
        <!-- Card Textures & Glows -->
        <div class="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative h-full flex flex-col justify-between z-10">
            <div class="flex justify-between items-start">
                <div class="flex flex-col gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-60">Carte Virtuelle</span>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-6 bg-yellow-500/20 rounded-md border border-yellow-500/30 flex items-center justify-center">
                            <div class="w-4 h-3 bg-yellow-500/40 rounded-sm"></div>
                        </div>
                        <span class="text-sm font-bold text-white/80">Gold Pass</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-rose-500/80 blur-[2px] opacity-60"></div>
                    <div class="w-8 h-8 rounded-full bg-amber-500/80 -ml-4 blur-[1px] opacity-60"></div>
                </div>
            </div>

            <div class="space-y-1">
                <p class="text-2xl font-mono tracking-[0.15em] filter drop-shadow-lg">
                    {{ $isActive ? $cardNumber : '•••• •••• •••• ••••' }}
                </p>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-[8px] font-bold uppercase opacity-50 mb-0.5">Titulaire</p>
                        <p class="text-xs font-bold tracking-wider uppercase">{{ $holderName }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[8px] font-bold uppercase opacity-50 mb-0.5">Expire fin</p>
                        <p class="text-xs font-bold tracking-wider">{{ $expiry }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lock Overlay -->
        @if(!$isActive)
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm flex flex-col items-center justify-center gap-3 z-20">
                <div class="w-12 h-12 rounded-full glass flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <p class="text-white font-bold text-sm tracking-wide">Activer ma carte</p>
            </div>
        @endif

        <!-- Floating animation when active -->
        <div class="absolute inset-0 bg-gradient-to-tr from-white/10 to-transparent opacity-30 pointer-events-none"></div>
    </div>

    @if(session()->has('card_message'))
        <div class="mt-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold text-center animate-bounce">
            {{ session('card_message') }}
        </div>
    @endif
</div>
