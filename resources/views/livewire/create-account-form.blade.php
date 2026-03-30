<div class="max-w-2xl mx-auto mt-20">
    <div class="glass-dark p-10 rounded-[2.5rem] border border-white/5 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-accent/20 rounded-full blur-3xl"></div>
        
        <div class="relative">
            <h2 class="text-3xl font-bold text-white mb-2">Ouvrir un compte</h2>
            <p class="text-slate-500 mb-10">Rejoignez AKWABA BANK et découvrez l'hospitalité numérique de l'excellence ivoirienne.</p>

            <form wire:submit="save" class="space-y-6">
                <div class="space-y-2">
                    <label for="holderName" class="block text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-1 ml-1">Nom du titulaire</label>
                    <input 
                        type="text" 
                        wire:model="holderName" 
                        id="holderName"
                        placeholder="Ex: Samuel Ekra"
                        class="w-full bg-slate-900/50 border border-white/10 rounded-2xl px-6 py-4 text-white placeholder-slate-700 focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent/50 transition-all font-bold text-lg"
                    >
                    @error('holderName') <span class="text-rose-500 text-xs mt-2 ml-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label for="email" class="block text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-1 ml-1">Adresse E-mail</label>
                    <input 
                        type="email" 
                        wire:model="email" 
                        id="email"
                        placeholder="Ex: samuel@exemple.com"
                        class="w-full bg-slate-900/50 border border-white/10 rounded-2xl px-6 py-4 text-white placeholder-slate-700 focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent/50 transition-all font-bold text-lg"
                    >
                    @error('email') <span class="text-rose-500 text-xs mt-2 ml-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label for="initialDeposit" class="block text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-1 ml-1">Dépôt initial (EUR)</label>
                    <div class="relative">
                        <input 
                            type="number" 
                            step="0.01"
                            wire:model="initialDeposit" 
                            id="initialDeposit"
                            placeholder="0.00"
                            class="w-full bg-slate-900/50 border border-white/10 rounded-2xl px-6 py-4 text-white placeholder-slate-700 focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent/50 transition-all font-bold text-2xl"
                        >
                        <div class="absolute right-6 top-1/2 -translate-y-1/2 text-accent font-bold">€</div>
                    </div>
                    @error('initialDeposit') <span class="text-rose-500 text-xs mt-2 ml-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="pt-6 flex items-center gap-4">
                    <a href="/" wire:navigate class="flex-1 py-4 glass text-center rounded-2xl text-white font-bold tracking-wide hover:bg-white/5 transition-all">
                        Annuler
                    </a>
                    <button type="submit" class="flex-1 py-4 bg-accent hover:bg-indigo-500 rounded-2xl text-white font-bold tracking-wide shadow-lg shadow-accent/20 transition-all flex items-center justify-center gap-3">
                        <span wire:loading.remove>Créer mon compte</span>
                        <span wire:loading>Création en cours...</span>
                        <svg wire:loading.remove xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
