<!-- /resources/views/layouts/partials/aside.blade.php -->
<aside class="w-64 flex-shrink-0 bg-gray-800 text-gray-300 p-4 flex flex-col h-screen overflow-y-auto">
    <!-- Logo/Header -->
    <div class="flex-shrink-0 mb-6">
        <a href="{{ route('dashboard.index') }}" class="text-white text-2xl font-semibold tracking-wider px-2">
            Admin Panel
        </a>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-grow">
        <ul class="space-y-1">
            <!-- Tableau de bord -->
            <li>
                <a href="{{ route('dashboard.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.index') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: home -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h7.5" /></svg>
                    <span>Tableau de bord</span>
                </a>
            </li>

            <!-- Section Divider -->
            <li class="px-2 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Contenu</li>

            <!-- Sliders -->
            <li>
                <a href="{{ route('dashboard.sliders.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('sliders.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: photo -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                    <span>Sliders</span>
                </a>
            </li>

            <!-- Articles (Posts) -->
            <li>
                <a href="{{ route('dashboard.post') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.post') || request()->routeIs('posts.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: document-text -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                    <span>Articles</span>
                </a>
            </li>

            <!-- Catégories (Posts) -->
            <li>
                <a href="{{ route('dashboard.categories.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.categories.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: squares-2x2 -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 8.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                    <span>Catégories</span>
                </a>
            </li>

            <!-- Actualités -->
            <li>
                <a href="{{ route('dashboard.news.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.news.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: newspaper -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18V6.375c0-.621.504-1.125 1.125-1.125h3.375m-3.375 0h10.5m-10.5 0L6.75 4.125M15 7.5h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18V6.375c0-.621.504-1.125 1.125-1.125h3.375M15 7.5L12 4.125m3 3L12 4.125" /></svg>
                    <span>Actualités</span>
                </a>
            </li>

            <!-- Catégories d'actualités -->
            <li>
                <a href="{{ route('dashboard.news_categories.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.news_categories.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: tag -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" /></svg>
                    <span>Catégories Actus</span>
                </a>
            </li>

            <!-- Section Divider -->
            <li class="px-2 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Interactions</li>

            <!-- FAQ -->
            <li>
                <a href="{{ route('dashboard.faq.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.faq.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: question-mark-circle -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                    <span>FAQ</span>
                </a>
            </li>

            <!-- Catégories de FAQ -->
            <li>
                <a href="{{ route('dashboard.categorie_faq.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.categorie_faq.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: clipboard-document-list -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75c0-.231-.035-.454-.1-.664M6.75 7.5h10.5a2.25 2.25 0 012.25 2.25v7.5a2.25 2.25 0 01-2.25 2.25H6.75a2.25 2.25 0 01-2.25-2.25v-7.5a2.25 2.25 0 012.25-2.25z" /></svg>
                    <span>Catégories FAQ</span>
                </a>
            </li>

            <!-- Contacts -->
            <li>
                <a href="{{ route('dashboard.contacts') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.contacts*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: envelope -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                    <span>Contacts</span>
                </a>
            </li>

            <!-- Newsletter -->
            <li>
                <a href="{{ route('dashboard.newsletter') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.newsletter*') || request()->routeIs('newsletter.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: user-plus -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" /></svg>
                    <span>Newsletter</span>
                </a>
            </li>
            
            <!-- Section Divider -->
            <li class="px-2 pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administration</li>
            
            <!-- Utilisateurs -->
            <li>
                <a href="{{ route('dashboard.users.index') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.users') || request()->routeIs('users.*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: users -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-2.257l-7.007-7.007-1.061 1.061a5.57 5.57 0 01-7.882 0l-1.06-1.06L3.16 17.65l1.06 1.061a5.57 5.57 0 010 7.882l1.06 1.061a5.57 5.57 0 017.882 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-2.257l-7.007-7.007-1.061 1.061a5.57 5.57 0 01-7.882 0l-1.06-1.06L3.16 17.65l1.06 1.061a5.57 5.57 0 010 7.882l1.06 1.061a5.57 5.57 0 017.882 0z" /></svg>
                    <span>Utilisateurs</span>
                </a>
            </li>

            <!-- Témoignages -->
            <li>
                <a href="{{ route('dashboard.testimonials') }}"
                   class="flex items-center p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard.testimonials*') ? 'bg-gray-900 text-white' : 'hover:bg-gray-700' }}">
                    <!-- Heroicon: chat-bubble-left-ellipsis -->
                    <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12c0 4.556 4.694 8.25 10.25 8.25.966 0 1.904-.07 2.803-.202a.75.75 0 01.697.21l2.122 2.122a.75.75 0 001.28-.53v-2.07c2.01-1.41 3.348-3.41 3.348-5.78 0-4.556-4.694-8.25-10.25-8.25S2.25 7.444 2.25 12z" />
                    </svg>
                    <span>Témoignages</span>
                </a>
            </li>

        </ul>
    </nav>

    <!-- Logout Button -->
    <div class="flex-shrink-0 mt-6 pt-4 border-t border-gray-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center p-2 rounded-lg transition-colors text-red-400 hover:bg-red-500 hover:text-white">
                <!-- Heroicon: arrow-left-on-rectangle -->
                <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>