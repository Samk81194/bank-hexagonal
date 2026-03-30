<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Income Bento -->
        <div class="p-6 glass-dark rounded-3xl border border-emerald-500/10 flex flex-col justify-between">
            <span class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Revenus Totaux</span>
            <div class="mt-4">
                <h4 class="text-3xl font-bold text-emerald-400">+{{ number_format($totalIn, 2, ',', ' ') }} €</h4>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-4 overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full" style="width: 100%"></div>
                </div>
            </div>
        </div>

        <!-- Expense Bento -->
        <div class="p-6 glass-dark rounded-3xl border border-rose-500/10 flex flex-col justify-between">
            <span class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Dépenses Totales</span>
            <div class="mt-4">
                <h4 class="text-3xl font-bold text-rose-500">-{{ number_format($totalOut, 2, ',', ' ') }} €</h4>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-4 overflow-hidden">
                    <div class="bg-rose-500 h-full rounded-full" style="width: {{ $totalIn > 0 ? min(100, ($totalOut / $totalIn) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Bento List -->
    <div class="glass-dark p-8 rounded-3xl border border-white/5">
        <h3 class="text-sm font-bold text-white uppercase tracking-widest mb-6">Répartition par catégorie</h3>
        <div class="space-y-5">
            @forelse($stats as $stat)
                <div class="flex items-center gap-4">
                    <div class="w-2 h-8 rounded-full {{ $stat['name'] === 'SALAIRE' ? 'bg-teal-400' : ($stat['name'] === 'DEPOT' ? 'bg-emerald-500' : 'bg-rose-500') }}"></div>
                    <div class="flex-1">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-bold text-slate-300">{{ $stat['name'] }}</span>
                            <span class="text-xs font-mono text-slate-500">{{ number_format($stat['total'], 0, ',', ' ') }} €</span>
                        </div>
                        <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $stat['name'] === 'SALAIRE' ? 'bg-teal-400' : ($stat['name'] === 'DEPOT' ? 'bg-emerald-500' : 'bg-rose-500') }}" style="width: {{ $stat['percentage'] }}%"></div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-slate-500 text-sm italic text-center py-4">Pas encore d'analyse de données disponible.</p>
            @endforelse
        </div>
    </div>
</div>
