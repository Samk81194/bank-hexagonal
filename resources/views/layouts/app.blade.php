<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'AKWABA BANK - Digital Ivorian Excellence' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-background-dark text-slate-200 font-sans antialiased selection:bg-accent selection:text-white">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-20 lg:w-64 glass-dark border-r border-white/5 flex flex-col items-center lg:items-stretch py-8 px-4 fixed h-full z-50">
            <div class="flex items-center gap-3 px-2 mb-12">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/40 rotate-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="hidden lg:block leading-none">
                    <span class="text-xl font-black tracking-tighter text-white uppercase">AKWABA BANK</span>
                    <p class="text-[8px] text-slate-500 font-bold tracking-[0.3em] mt-0.5">L'EXCELLENCE IVOIRIENNE</p>
                </div>
            </div>

            <nav class="flex-1 space-y-2">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-accent text-white shadow-lg shadow-accent/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1.1 1.1 0 001 1h3m10-11l2 2m-2-2v10a1.1 1.1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="hidden lg:block font-medium">Tableau de bord</span>
                </a>
                
                <a href="{{ route('dashboard') }}#mes-comptes" class="flex items-center gap-3 px-3 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="hidden lg:block font-medium">Mes Comptes</span>
                </a>
            </nav>

            <div class="mt-auto px-2">
                 <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-white/5 border border-white/5">
                    <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold">EK</div>
                    <div class="hidden lg:block">
                        <p class="text-sm font-semibold text-white">Samuel Ekra</p>
                        <p class="text-[10px] text-slate-500 uppercase tracking-widest">Premium User</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-20 lg:ml-64 p-8 relative overflow-x-hidden">
            <!-- Decorative blobs -->
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-accent/10 rounded-full blur-[120px] -z-10"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-violet-500/10 rounded-full blur-[120px] -z-10"></div>

            <header class="flex justify-between items-center mb-10">
                <div class="flex items-center gap-10">
                    <div>
                        <h1 class="text-3xl font-black text-white tracking-tighter">{{ $title ?? 'Dashboard' }}</h1>
                        <p class="text-slate-500 text-xs font-medium uppercase tracking-widest mt-1">Espace sécurisé - Samuel Ekra</p>
                    </div>

                    <div class="hidden xl:flex items-center gap-3 glass px-4 py-2 rounded-xl border border-white/5 w-64 group focus-within:border-accent/40 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500 group-focus-within:text-accent transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <input type="text" placeholder="Rechercher..." class="bg-transparent border-none focus:ring-0 text-xs text-white placeholder-slate-600 w-full">
                        <kbd class="text-[8px] font-bold text-slate-700 bg-slate-900 px-1 rounded shadow-sm">/</kbd>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="p-2.5 rounded-xl glass hover:bg-white/10 transition-all text-slate-400 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </button>
                    <a href="{{ route('accounts.create') }}" wire:navigate class="px-5 py-2.5 bg-accent hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-accent/20 transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Ouvrir un compte
                    </a>
                </div>
            </header>

            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
