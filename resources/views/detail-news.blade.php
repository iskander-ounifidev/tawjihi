<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- ================= SEO & Social Meta Tags ================= -->
    <title>{{ $newsItem->title }} - توجيهي</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($newsItem->content), 155, '...') }}">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, اخبار, تعليم, تونس, التعليم التونسي, {{ $newsItem->title }}">
    <meta name="author" content="{{ $newsItem->author->name ?? 'فريق توجيهي' }}">
    <link rel="canonical" href="{{ route('news.show', $newsItem->slug) }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="{{ $newsItem->title }} - توجيهي">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($newsItem->content), 155, '...') }}">
    <meta property="og:image" content="{{ $newsItem->image ? asset('storage/' . $newsItem->image) : asset('logo-tawjihi.svg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $newsItem->title }} - توجيهي">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($newsItem->content), 155, '...') }}">
    <meta name="twitter:image" content="{{ $newsItem->image ? asset('storage/' . $newsItem->image) : asset('logo-tawjihi.svg') }}">
    {{-- ================================================= --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.tailwindcss.com/3.3.5?plugins=typography"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Tajawal', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    @include('layouts.header')
    
    <main class="container mx-auto max-w-7xl px-4 my-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            
            <article class="lg:col-span-8 bg-white rounded-2xl shadow-lg p-6 md:p-10">
                <!-- Category Badge -->
                @if($newsItem->category)
                <div class="mb-4">
                    {{-- Donnée dynamique : Nom de la catégorie --}}
                    <a href="{{ route('actualite', ['category' => $newsItem->category->slug]) }}" class="inline-block bg-blue-100 text-blue-700 py-1 px-4 rounded-full text-sm font-semibold hover:bg-blue-200">
                        {{ $newsItem->category->name }}
                    </a>
                </div>
                @endif

                <!-- Headline -->
                {{-- Donnée dynamique : Titre de l'article --}}
                <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-6 leading-tight">
                    {{ $newsItem->title }}
                </h1>
                
                <!-- Metadata -->
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mb-8 text-slate-500 border-y border-slate-200 py-4">
                    @if($newsItem->author)
                    <div class="flex items-center gap-2">
                        {{-- Donnée dynamique : Auteur --}}
                        <img src="{{ $newsItem->author->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($newsItem->author->name) . '&background=random' }}" class="w-8 h-8 rounded-full" alt="{{ $newsItem->author->name }}">
                        <span>بقلم: {{ $newsItem->author->name }}</span>
                    </div>
                    @endif
                    <div class="flex items-center gap-2">
                        <i class="far fa-clock text-blue-500"></i>
                        {{-- Donnée dynamique : Date de publication formatée --}}
                        <span>{{ \Carbon\Carbon::parse($newsItem->published_at)->translatedFormat('d F Y') }}</span>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="w-full overflow-hidden rounded-2xl mb-8 shadow-md">
                    {{-- Donnée dynamique : Image de l'article --}}
                    <img src="{{ $newsItem->image ? asset('storage/' . $newsItem->image) : 'https://placehold.co/1200x600/e2e8f0/475569?text=صورة' }}" 
                         alt="{{ $newsItem->title }}" 
                         class="w-full h-full object-cover">
                </div>

                <!-- Article Body -->
                {{-- Donnée dynamique : Contenu de l'article. Utilisation de {!! !!} pour interpréter le HTML (gras, listes, etc.) --}}
                <div class="prose prose-lg prose-slate max-w-none">
                    {!! $newsItem->content !!}
                </div>
                
                {{-- Author Bio (si l'auteur existe) --}}
                @if($newsItem->author)
                <div class="mt-10 p-6 bg-slate-50 rounded-2xl flex flex-col sm:flex-row items-center gap-6">
                    <img src="{{ $newsItem->author->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($newsItem->author->name) . '&background=random' }}" class="w-20 h-20 rounded-full shadow-md" alt="{{ $newsItem->author->name }}">
                    <div>
                        <h4 class="text-xl font-bold text-slate-800">{{ $newsItem->author->name }}</h4>
                        <p class="text-slate-600 mt-1">{{ $newsItem->author->bio ?? 'مساهم في الموقع' }}</p>
                    </div>
                </div>
                @endif

                {{-- La section des commentaires peut être un composant Livewire ou chargée via JS --}}
                {{-- Pour l'instant, c'est un placeholder --}}
                <div class="mt-12">
                    <h3 class="text-2xl font-bold mb-6 text-slate-800">التعليقات</h3>
                    <p class="text-slate-600">نظام التعليقات قيد التطوير.</p>
                </div>
            </article>

            <!-- Sticky Sidebar -->
            <aside class="lg:col-span-4">
                <div class="sticky top-28 space-y-8">
                    <!-- Social Share -->
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-bold mb-4">شارك المقال</h3>
                        <div class="flex items-center gap-2">
                            {{-- Liens de partage dynamiques --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="social-btn hover:bg-blue-600"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($newsItem->title) }}" target="_blank" class="social-btn hover:bg-black"><i class="fab fa-twitter"></i></a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($newsItem->title . ' ' . url()->current()) }}" target="_blank" class="social-btn hover:bg-green-500"><i class="fab fa-whatsapp"></i></a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}&title={{ urlencode($newsItem->title) }}" target="_blank" class="social-btn hover:bg-blue-700"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    
                    <!-- Related Articles (s'il y en a) -->
                    @if(isset($relatedNews) && $relatedNews->count() > 0)
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-bold mb-4">مقالات ذات صلة</h3>
                        <div class="space-y-4">
                            @foreach($relatedNews as $related)
                            <a href="{{ route('news.show', $related->slug) }}" class="flex items-center gap-4 group">
                                <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                    <img src="{{ $related->image ? asset('storage/' . $related->image) : 'https://placehold.co/100x100' }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 leading-tight group-hover:text-blue-600">{{ $related->title }}</h4>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </aside>
        </div>
    </main>

    @include('layouts.newsletter')
    @include('layouts.footer')
    
    <style>
      .social-btn { @apply w-12 h-12 flex items-center justify-center bg-slate-100 rounded-full text-slate-600 text-lg transition-all duration-300; }
      .social-btn:hover { @apply text-white scale-110; }
    </style>
</body>
</html>