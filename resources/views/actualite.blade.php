{{-- resources/views/actualite.blade.php --}}

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأخبار التعليمية - توجيهي</title>
    <meta name="description" content="تابع آخر أخبار ومستجدات التعليم في تونس عبر موقع توجيهي. كل جديد حول المنظومة التعليمية التونسية.">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, اخبار, تعليم, تونس, التعليم التونسي, مستجدات التعليم">
    <meta property="og:title" content="الأخبار التعليمية - توجيهي" />
    <meta property="og:description" content="تابع آخر أخبار ومستجدات التعليم في تونس عبر موقع توجيهي. كل جديد حول المنظومة التعليمية التونسية." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('logo-tawjihi.svg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Tajawal', 'sans-serif'] } } } }
    </script>
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .filter-btn { @apply py-2 px-5 rounded-full font-semibold transition bg-white text-slate-600 shadow-sm border border-slate-200; }
        .filter-btn.active { @apply bg-blue-600 text-white border-blue-600; }
        .filter-btn:not(.active):hover { @apply bg-slate-100; }
        .pagination { display: flex; justify-content: center; gap: 0.5rem; }
        .pagination span, .pagination a { display: inline-flex; align-items: center; justify-content: center; padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; background-color: white; color: #475569; font-weight: 500; }
        .pagination a:hover { background-color: #f1f5f9; }
        .pagination .active span { background-color: #2563eb; color: white; border-color: #2563eb; font-weight: 700; }
        .pagination .disabled span { background-color: #f8fafc; color: #94a3b8; cursor: not-allowed; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    @include('layouts.header')
    
    <main>
        <div class="bg-gradient-to-br from-blue-600 to-sky-500 text-white pt-16 pb-20">
            <div class="container mx-auto max-w-7xl px-4 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">أخبار التعليم</h1>
                <p class="text-lg md:text-xl max-w-3xl mx-auto opacity-90">تابع آخر المستجدات في المنظومة التعليمية التونسية.</p>
            </div>
        </div>
        
        <div class="container mx-auto max-w-5xl px-4 my-16">
            
            <!-- Le formulaire est correct et envoie les données à la bonne route -->
            <form method="GET" action="{{ route('actualite') }}">
                <div class="bg-white/80 backdrop-blur-sm sticky top-[80px] z-40 py-5 mb-10">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        {{-- Filtres --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            <a href="{{ route('actualite') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">الكل</a>
                            @foreach ($categories as $category)
                                <a href="{{ route('actualite', ['category' => $category->slug]) }}" class="filter-btn {{ request('category') == $category->slug ? 'active' : '' }}">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                        {{-- Barre de recherche --}}
                        <div class="relative w-full sm:w-64">
                            <input type="text" name="search" placeholder="ابحث في الأخبار..." value="{{ request('search') }}" class="w-full bg-slate-100 border-transparent rounded-full py-2.5 ps-10 pe-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition">
                            <i class="fas fa-search absolute start-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        </div>
                    </div>
                </div>
            </form>

            <div class="space-y-10">
                @forelse ($news as $item)
                    <article class="group grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 items-center">
                        <a href="{{ route('news.show', $item->slug) }}" class="md:col-span-1 block overflow-hidden rounded-2xl shadow-md">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/800x600/e2e8f0/475569?text=صورة' }}" alt="{{ $item->title }}" class="w-full h-full object-cover aspect-video transition-transform duration-500 group-hover:scale-105">
                        </a>
                        <div class="md:col-span-2">
                            @if($item->category)
                            <span class="inline-block bg-blue-100 text-blue-700 py-1 px-3 rounded-full text-sm font-semibold mb-3">{{ $item->category->name }}</span>
                            @endif
                            <h2 class="text-2xl font-extrabold mb-3 leading-snug">
                                <a href="{{ route('news.show', $item->slug) }}" class="hover:text-blue-600 transition-colors">{{ $item->title }}</a>
                            </h2>
                            <p class="text-slate-600 mb-4">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 180) }}</p>
                            <div class="text-sm text-slate-500 flex items-center gap-4">
                                @if($item->author)
                                <span><i class="fas fa-user me-1.5"></i>{{ $item->author->name }}</span>
                                @endif
                                <span><i class="fas fa-clock me-1.5"></i>{{ \Carbon\Carbon::parse($item->published_at)->diffForHumans() }}</span>
                            </div>
                        </div>
                    </article>

                    @if (!$loop->last) <hr class="border-slate-200"> @endif
                @empty
                    <div class="text-center py-16 bg-white rounded-lg shadow">
                        <i class="fas fa-newspaper fa-3x text-slate-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-slate-700">لا توجد أخبار لعرضها</h3>
                        <p class="text-slate-500 mt-2">لم يتم العثور على نتائج. حاول تغيير الفلاتر أو البحث.</p>
                        <a href="{{ route('actualite') }}" class="mt-6 inline-block bg-blue-600 text-white font-bold py-2 px-5 rounded-lg hover:bg-blue-700">Voir toutes les actualités</a>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-16">
                {{-- La pagination fonctionnera correctement grâce à withQueryString() dans le contrôleur --}}
                {{ $news->links() }}
            </div>
        </div>
    </main>

    @include('layouts.newsletter')
    @include('layouts.footer')
</body>
</html>