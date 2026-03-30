<div class="space-y-10">
    @if (session()->has('message'))
        <div class="p-6 glass border border-emerald-500/20 bg-emerald-500/10 rounded-2xl flex items-center gap-4 text-emerald-400 font-bold animate-in fade-in slide-in-from-top duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            {{ session('message') }}
        </div>
    @endif
    <!-- Summary Stats -->
    <!-- Total Balance Hero -->
    <div class="relative overflow-hidden glass-dark p-10 rounded-[3rem] border border-white/5 group">
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-accent/20 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute -bottom-32 -left-32 w-64 h-64 bg-emerald-500/10 rounded-full blur-[80px]"></div>
        
        <div class="relative flex flex-col md:flex-row justify-between items-center gap-10">
            <div class="space-y-4 text-center md:text-left">
                <span class="px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em]">Patrimoine Global</span>
                <h1 class="text-6xl font-black text-white tracking-tighter">{{ number_format($totalBalance, 2, ',', ' ') }} <span class="text-2xl font-medium text-slate-600">EUR</span></h1>
                <div class="flex items-center justify-center md:justify-start gap-4">
                    <div class="flex items-center gap-2 text-emerald-400 text-sm font-bold bg-emerald-500/10 px-3 py-1 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                        <span>+2.4%</span>
                    </div>
                    <p class="text-slate-500 text-xs font-medium">Evolution vs mois dernier</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 w-full md:w-auto">
                <div class="p-6 glass rounded-[2rem] border border-white/10 flex flex-col items-center gap-2 group/btn hover:bg-white/5 transition-all cursor-pointer">
                    <div class="w-12 h-12 rounded-2xl bg-accent/20 flex items-center justify-center text-accent group-hover/btn:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <span class="text-[10px] font-bold text-white uppercase tracking-widest">Payer</span>
                </div>
                <div class="p-6 glass rounded-[2rem] border border-white/10 flex flex-col items-center gap-2 group/btn hover:bg-white/5 transition-all cursor-pointer">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 group-hover/btn:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    </div>
                    <span class="text-[10px] font-bold text-white uppercase tracking-widest">Recharger</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Accounts Cards -->
    <div id="mes-comptes">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-white tracking-tight">Mes Comptes</h2>
            <button class="text-accent hover:text-white text-sm font-semibold transition-all">Voir tout</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @forelse($accounts as $account)
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/20 to-violet-500/20 rounded-[2rem] blur-xl opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                    <div class="glass-dark p-8 rounded-[2rem] border border-white/5 relative overflow-hidden transition-all duration-300 group-hover:translate-y-[-5px]">
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 glass rounded-2xl flex items-center justify-center text-accent">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-accent/10 border border-accent/20 text-accent text-xs font-bold uppercase tracking-widest">Compte Courant</span>
                        </div>

                        <div class="space-y-1 mb-10">
                            <p class="text-slate-500 text-xs font-semibold uppercase tracking-widest">{{ $account['holder_name'] }}</p>
                            <h4 class="text-2xl font-bold text-white">{{ number_format($account['balance'], 2, ',', ' ') }} {{ $account['currency'] }}</h4>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1">
                                <p class="text-slate-600 text-[10px] font-bold uppercase tracking-widest">Numéro de compte</p>
                                <p class="text-slate-300 font-mono tracking-widest text-sm">{{ $account['account_number'] }}</p>
                            </div>
                            <div class="flex flex-col gap-1 text-right">
                                <p class="text-slate-600 text-[10px] font-bold uppercase tracking-widest">Carte Bancaire</p>
                                <p class="text-slate-300 font-mono tracking-widest text-sm">**** {{ substr($account['card_number'], -4) }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-8 flex gap-3">
                            <a href="{{ route('accounts.show', ['accountId' => $account['uuid']]) }}" wire:navigate class="flex-1 py-3 glass rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-white/5 transition-all text-center">Détails</a>
                            <a href="{{ route('accounts.deposit', ['accountId' => $account['uuid']]) }}" wire:navigate class="w-12 h-12 glass rounded-xl flex items-center justify-center hover:bg-white/5 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full glass-dark p-20 rounded-[2rem] border border-dashed border-white/10 flex flex-col items-center text-center">
                    <div class="w-16 h-16 glass rounded-full flex items-center justify-center mb-6 text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <h5 class="text-xl font-bold text-white">Aucun compte trouvé</h5>
                    <p class="text-slate-500 mt-2">Commencez par créer votre premier compte bancaire.</p>
                    <button class="mt-8 px-6 py-3 bg-accent rounded-xl font-bold text-white shadow-lg shadow-accent/20">Créer un compte</button>
                </div>
            @endforelse
        </div>
    </div>
</div>
