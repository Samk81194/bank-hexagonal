<div class="space-y-10">
    <!-- Header Summary Card -->
    <div class="glass-dark p-8 rounded-[2rem] border border-white/5 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-accent/10 rounded-full blur-3xl"></div>
        
        <div class="flex flex-col lg:flex-row justify-between gap-12 relative">
            <div class="space-y-8 flex-1">
                <div>
                    <span class="px-3 py-1 rounded-full bg-accent/10 border border-accent/20 text-accent text-xs font-bold uppercase tracking-widest">Compte Courant</span>
                    <h2 class="text-5xl font-bold text-white mt-4 tracking-tight">{{ number_format($account['balance'], 2, ',', ' ') }} <span class="text-xl font-normal text-slate-500">EUR</span></h2>
                    <p class="text-slate-400 font-medium mt-1">Solde actuel disponible</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-5 glass rounded-2xl border border-white/10 overflow-hidden group">
                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-2 transition-colors group-hover:text-accent">IBAN</p>
                        <p class="text-slate-200 font-mono text-sm tracking-widest break-all leading-relaxed">
                            {{ implode(' ', str_split($account['iban'], 4)) }}
                        </p>
                    </div>
                    <div class="p-5 glass rounded-2xl border border-white/10 overflow-hidden group">
                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-2 transition-colors group-hover:text-accent">Numéro de compte</p>
                        <p class="text-slate-200 font-mono text-sm tracking-widest leading-relaxed">
                            {{ $account['number'] }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('accounts.deposit', ['accountId' => $accountId]) }}" wire:navigate class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 rounded-xl text-white text-sm font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Dépôt
                    </a>
                    <a href="{{ route('accounts.transfer', ['fromAccountId' => $accountId]) }}" wire:navigate class="px-6 py-3 glass hover:bg-white/5 rounded-xl text-white text-sm font-bold transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        Virement
                    </a>
                    <button 
                        wire:click="deleteAccount" 
                        wire:confirm="Êtes-vous sûr de vouloir supprimer ce compte définitivement ? Toutes les transactions seront effacées." 
                        wire:loading.attr="disabled"
                        wire:target="deleteAccount"
                        class="px-6 py-3 border border-rose-500/30 bg-rose-500/10 hover:bg-rose-500 hover:text-white text-rose-500 rounded-xl text-sm font-bold transition-all flex items-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg wire:loading.remove wire:target="deleteAccount" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <svg wire:loading wire:target="deleteAccount" class="animate-spin h-4 w-4 text-rose-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="deleteAccount">Supprimer le compte</span>
                        <span wire:loading wire:target="deleteAccount">Suppression...</span>
                    </button>
                </div>
            </div>

            <!-- Virtual Card Section -->
            <div class="w-full lg:w-96 flex-shrink-0">
                <livewire:card-manager :accountId="$accountId" />
            </div>
        </div>
    </div>

    <!-- Statistics & Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- History -->
        <div class="lg:col-span-2">
            <div class="flex justify-between items-center mb-6 px-2">
                <div>
                    <h3 class="text-2xl font-bold text-white tracking-tight">Dernières transactions</h3>
                    <p class="text-slate-500 text-sm mt-1">Données temps réel</p>
                </div>
            </div>

            <div class="glass-dark rounded-[2.5rem] border border-white/5 overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-white/5 bg-white/5">
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-bold uppercase tracking-widest">Type</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-bold uppercase tracking-widest">Catégorie</th>
                            <th class="px-8 py-5 text-slate-500 text-[10px] font-bold uppercase tracking-widest text-right">Montant</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($transactions as $tx)
                            <tr class="hover:bg-white/5 transition-all group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl glass flex items-center justify-center {{ $tx['color'] }} group-hover:scale-110 transition-all">
                                            @if($tx['icon'] === 'sparkles')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                                            @elseif($tx['icon'] === 'arrow-down')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-slate-200 font-bold leading-tight">{{ $tx['type'] }}</p>
                                            <p class="text-slate-500 text-[10px]">{{ $tx['date'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-2 py-1 rounded-md bg-white/5 border border-white/10 text-slate-400 text-[9px] font-bold uppercase tracking-wider">{{ $tx['category'] }}</span>
                                </td>
                                <td class="px-8 py-6 text-right font-bold {{ $tx['amount'] >= 0 ? 'text-emerald-400' : 'text-rose-500' }}">
                                    {{ $tx['amount'] > 0 ? '+' : '' }}{{ number_format($tx['amount'], 2, ',', ' ') }} €
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-8 py-20 text-center text-slate-500">Aucune donnée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analytics -->
        <div>
            <h3 class="text-2xl font-bold text-white tracking-tight mb-6">Analytique</h3>
            <livewire:spending-analytics :accountId="$accountId" />
        </div>
    </div>
</div>
