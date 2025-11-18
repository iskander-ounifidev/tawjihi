 <header class="fixed top-0 left-0 right-0 z-50 bg-white backdrop-blur-md border-b border-slate-200 shadow-sm transition-all duration-300 font-tajawal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <img src="{{ asset('/logo-tawjihi.svg') }}" alt="Logo" class="w-28 h-12 group-hover:scale-105 transition-transform">
                 </a>
            </div>

            <!-- Navigation -->
            <nav class="hidden md:flex space-x-6 rtl:space-x-reverse">
                @php
                    $navLinks = [
                        ['route' => 'home', 'label' => 'الرئيسية', 'icon' => 'fas fa-home'],
                        ['route' => 'articles', 'label' => 'مدونة'],
                        ['route' => 'actualite', 'label' => 'اخبار'],
                        ['route' => 'faq', 'label' => 'سوال و جواب'],
                        ['route' => 'testimonials', 'label' => 'حكايات الطالب'],
                        ['route' => 'contact', 'label' => 'كلمونا'],
                    ];
                @endphp
                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="nav-link {{ request()->routeIs($link['route'] . '*') ? 'active' : '' }}">
                        @if(isset($link['icon']))
                            <i class="{{ $link['icon'] }} ml-1"></i>
                        @endif
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Action Button -->
            <div class="flex items-center gap-3">
                <a href="https://score.tawjihi.tn/" target="_blank"
                   class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-blue-700 border border-blue-600 bg-blue-50 hover:bg-blue-100 transition-all duration-200 shadow-sm">
                    <i class="fas fa-calculator text-sm"></i> احسب سكورك
                </a>
                <button id="mobile-menu-btn"
                        class="md:hidden text-xl text-gray-600 hover:text-blue-600 transition-all">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-nav" class="hidden md:hidden bg-white/95 backdrop-blur-md shadow-xl">
        <ul class="flex flex-col py-4 space-y-1 px-6">
            @foreach($navLinks as $link)
                <li>
                    <a href="{{ route($link['route']) }}"
                       class="block px-4 py-3 text-sm rounded-md text-center {{ request()->routeIs($link['route'] . '*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'hover:bg-slate-100' }}">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
            <li class="sm:hidden pt-4">
                <a href="{{ route('calcule-score') }}"
                   class="flex justify-center items-center gap-2 w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
                    <i class="fas fa-calculator text-sm"></i> احسب سكورك
                </a>
            </li>
        </ul>
    </div>
</header>

<style>
    .nav-link {
        position: relative;
        padding: 0.5rem 0.25rem;
        font-size: 0.95rem;
        color: #475569;
        font-weight: 500;
        border-radius: 0.5rem;
        transition: color 0.3s, background 0.3s;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 30%;
        right: 30%;
        height: 2px;
        background: linear-gradient(to right, #2563eb, #a21caf);
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.3s ease;
    }
    .nav-link:hover::after,
    .nav-link.active::after {
        transform: scaleX(1);
    }
    .nav-link:hover,
    .nav-link.active {
        color: #2563eb;
        font-weight: 600;
        background-color: #f1f5f9;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileNav = document.getElementById('mobile-nav');

        if (mobileMenuBtn && mobileNav) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileNav.classList.toggle('hidden');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });
        }
    });
</script>
