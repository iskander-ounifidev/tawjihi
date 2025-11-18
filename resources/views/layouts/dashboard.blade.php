<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    {{-- Le titre de la page sera dynamique --}}
    <title>@yield('title', 'Dashboard') - Mon Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Scripts --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Alpine.js est parfait pour gérer l'interactivité (menus déroulants, etc.) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- On pourra ajouter des styles spécifiques à chaque page si besoin --}}
    @stack('styles')
</head>
<body class="bg-slate-100 font-sans">

    {{-- Utilisation d'Alpine.js pour gérer l'état d'ouverture des menus --}}
    <div x-data="{ mobileMenuOpen: false, profileMenuOpen: false }" class="flex flex-col min-h-screen">

        <!-- HEADER / NAVBAR -->
        <header class="bg-white shadow-md sticky top-0 z-40">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Section de gauche: Logo et Nav principale -->
                    <div class="flex items-center">
                        <a href="#" class="flex-shrink-0 font-bold text-xl text-indigo-600">
                           AdminPanel
                        </a>
                        <!-- Nav pour grand écran -->
                        <nav class="hidden md:ml-10 md:flex md:space-x-8">
                            <a href="#" class="font-medium text-slate-500 hover:text-slate-900 transition-colors {{ request()->routeIs('dashboard.index') ? 'text-slate-900' : '' }}">Tableau de bord</a>
                            <a href="{{ route('dashboard.news.index') }}" class="font-medium text-slate-500 hover:text-slate-900 transition-colors {{ request()->routeIs('dashboard.news.*') ? 'text-slate-900' : '' }}">Actualités</a>
                            <a href="{{ route('dashboard.news_categories.index') }}" class="font-medium text-slate-500 hover:text-slate-900 transition-colors {{ request()->routeIs('dashboard.news_categories.*') ? 'text-slate-900' : '' }}">Catégories</a>
                            <a href="{{ route('dashboard.faq.index') }}" class="font-medium text-slate-500 hover:text-slate-900 transition-colors {{ request()->routeIs('dashboard.faq.*') ? 'text-slate-900' : '' }}">FAQ</a>
                        </nav>
                    </div>

                    <!-- Section de droite: Icônes et menu profil -->
                    <div class="flex items-center">
                        <div class="hidden md:flex items-center space-x-4">
                            <button class="text-slate-400 hover:text-slate-500">
                                <span class="sr-only">Notifications</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-5-5.917V5a2 2 0 10-4 0v.083A6 6 0 004 11v3.159c0 .538-.214 1.055-.595 1.436L2 17h5m8 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                            </button>
                            <!-- Menu profil dropdown -->
                            <div class="relative">
                                <button @click="profileMenuOpen = !profileMenuOpen" class="flex items-center space-x-2">
                                    <span class="font-medium text-sm text-slate-700">{{ Auth::user()->name ?? 'Utilisateur' }}</span>
                                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'U') }}&background=random" alt="">
                                </button>
                                <div x-show="profileMenuOpen" @click.outside="profileMenuOpen = false" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5"
                                     style="display: none;">
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">Mon Profil</a>
                                    <!-- Logout Form -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <a href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); this.closest('form').submit();"
                                           class="block w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                            Déconnexion
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Bouton menu mobile -->
                        <div class="md:hidden">
                            <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100">
                                <span class="sr-only">Ouvrir le menu</span>
                                <svg x-show="!mobileMenuOpen" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                <svg x-show="mobileMenuOpen" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Mobile -->
            <div x-show="mobileMenuOpen" class="md:hidden">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50">Tableau de bord</a>
                    <a href="{{ route('dashboard.news.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50">Actualités</a>
                    <a href="{{ route('dashboard.news_categories.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50">Catégories</a>
                    <a href="{{ route('dashboard.faq.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50">FAQ</a>
                </div>
                <div class="pt-4 pb-3 border-t border-slate-200">
                    <div class="flex items-center px-5">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'U') }}&background=random" alt="">
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-slate-800">{{ Auth::user()->name ?? 'Utilisateur' }}</div>
                            <div class="text-sm font-medium text-slate-500">{{ Auth::user()->email ?? '' }}</div>
                        </div>
                    </div>
                    <div class="mt-3 px-2 space-y-1">
                        <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50">Mon Profil</a>
                         <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); this.closest('form').submit();"
                               class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50">
                                Déconnexion
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENU PRINCIPAL DE LA PAGE -->
        <main class="flex-grow">
            {{-- Le contenu de chaque page sera injecté ici --}}
            @yield('content')
        </main>
    </div>

    {{-- On pourra ajouter des scripts spécifiques à chaque page si besoin --}}
    @stack('scripts')
</body>
</html>