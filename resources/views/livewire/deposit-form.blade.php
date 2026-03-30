<div class="max-w-2xl mx-auto mt-20">
    <div class="glass-dark p-10 rounded-[2.5rem] border border-white/5 relative overflow-hidden">
        <h2 class="text-3xl font-bold text-white mb-2">Déposer de l'argent</h2>
        <p class="text-slate-500 mb-10">Alimentez votre compte instantanément via Event Sourcing.</p>

        <form wire:submit="save" class="space-y-6">
            <!-- Category Selection -->
            <div class="space-y-4">
                <label class="block text-slate-400 text-sm font-medium mb-2 ml-1 uppercase tracking-widest text-[10px] font-bold">Catégorie du dépôt</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($categories as $key => $label)
                        <label class="relative flex flex-col p-4 glass hover:bg-white/5 rounded-2xl border border-white/5 cursor-pointer transition-all {{ $category === $key ? 'ring-2 ring-emerald-500 border-emerald-500/50 bg-emerald-500/10' : '' }}">
                            <input type="radio" wire:model.live="category" value="{{ $key }}" class="sr-only">
                            <span class="text-xs font-bold {{ $category === $key ? 'text-emerald-400' : 'text-slate-400' }}">{{ $label }}</span>
                            @if($category === $key)
                                <div class="absolute top-2 right-2 w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="space-y-2">
                <label for="amount" class="block text-slate-400 text-sm font-medium mb-2 ml-1 uppercase tracking-widest text-[10px] font-bold">Montant à déposer (EUR)</label>
                <div class="relative">
                    <input 
                        type="number" 
                        step="0.01"
                        wire:model="amount" 
                        id="amount"
                        placeholder="0.00"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent/50 transition-all font-bold text-2xl"
                    >
                    <div class="absolute right-6 top-1/2 -translate-y-1/2 text-accent font-bold">€</div>
                </div>
                @error('amount') <span class="text-rose-500 text-xs mt-2 ml-1 block font-bold">{{ $message }}</span> @enderror
            </div>

            <div class="pt-6 flex items-center gap-4">
                <a href="/" wire:navigate class="flex-1 py-4 glass text-center rounded-2xl text-white font-bold hover:bg-white/5 transition-all">
                    Annuler
                </a>
                <button type="submit" class="flex-1 py-4 bg-emerald-500 hover:bg-emerald-600 rounded-2xl text-white font-bold shadow-lg shadow-emerald-500/20 transition-all flex items-center justify-center gap-3">
                    <span wire:loading.remove>Confirmer le dépôt</span>
                    <span wire:loading>Traitement...</span>
                </button>
            </div>
        </form>
    </div>
</div>
