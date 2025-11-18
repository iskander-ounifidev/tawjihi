<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>توجيهي - المدونة التعليمية</title>
    <meta name="description" content="تابع آخر المقالات والأخبار التعليمية في تونس عبر موقع توجيهي. كل جديد حول المنظومة التعليمية التونسية.">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, تعليم, تونس, مدونة, اخبار, التعليم التونسي">
    <meta property="og:title" content="توجيهي - المدونة التعليمية" />
    <meta property="og:description" content="تابع آخر المقالات والأخبار التعليمية في تونس عبر موقع توجيهي. كل جديد حول المنظومة التعليمية التونسية." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('logo-tawjihi.svg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        // Customizations for Tailwind CSS
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Tajawal', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        /* A simple fix to ensure font is applied before Tailwind loads */
        body { font-family: 'Tajawal', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 leading-loose overflow-x-hidden pt-[88px]">
    @include('layouts.header') 
    @include('layouts.slide') 

    {{-- Assurez-vous d'avoir configuré Carbon en arabe dans votre AppServiceProvider pour que diffForHumans() fonctionne correctement --}}
{{-- Par exemple, en ajoutant Carbon\Carbon::setLocale(config('app.locale')); dans la méthode boot() --}}

{{-- =================================== --}}
{{-- SECTION 1 : DERNIERS ARTICLES       --}}
{{-- =================================== --}}
@if(isset($latestPosts) && $latestPosts->count() > 0)
<section class="py-12 md:py-20 bg-slate-50">
    <div class="container mx-auto max-w-7xl px-4">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800">أحدث المقالات</h2>
            {{-- Le lien utilise la classe "gap-2" pour un espacement propre entre le texte et l'icône --}}
            <a href="{{ route('actualite') }}" class="group flex items-center gap-2 text-blue-600 font-semibold transition-colors duration-300 hover:text-blue-700">
                <span>عرض الكل</span>
                <i class="fas fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1.5"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($latestPosts as $post)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-md transition-all duration-400 ease-in-out hover:-translate-y-1.5 hover:shadow-xl flex flex-col">
                    <div class="h-52 overflow-hidden">
                        <a href="{{ route('posts.show', $post->slug) }}" class="block h-full">
                            <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/600x400/e2e8f0/475569?text=مقالة' }}" 
                                 alt="{{ $post->title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
                        </a>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-4 mb-4">
                            @if ($post->categories->isNotEmpty())
                                <div class="bg-blue-100 text-blue-600 py-1 px-3 rounded-full text-sm font-semibold">
                                    {{ $post->categories->first()->name }}
                                </div>
                            @endif
                            <div class="text-slate-500 flex items-center text-sm gap-2">
                                <i class="far fa-calendar"></i>
                                <span>
                                    @if ($post->published_at)
                                        {{ \Illuminate\Support\Carbon::parse($post->published_at)->diffForHumans() }}
                                    @else
                                        غير متوفر
                                    @endif
                                </span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-slate-800 flex-grow">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-blue-600 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-slate-500 mb-5">
                            {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 100) }}
                        </p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="flex items-center gap-2 text-blue-600 font-semibold group-hover:text-blue-700">
                            <span>اقرأ المزيد</span>
                            <i class="fas fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

 {{-- ============================================= --}}
{{-- SECTION 2 : DERNIÈRES ACTUALITÉS (نموذج جديد) --}}
{{-- ============================================= --}}
@if(isset($latestNews) && $latestNews->count() > 0)
<section class="py-12 md:py-20 bg-white">
    <div class="container mx-auto max-w-7xl px-4">
        {{-- En-tête de la section (inchangé) --}}
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800">آخر الأخبار</h2>
            <a href="{{ route('articles') }}" class="group flex items-center gap-2 text-green-600 font-semibold transition-colors duration-300 hover:text-green-700">
                <span>عرض الكل</span>
                <i class="fas fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1.5"></i>
            </a>
        </div>
        
        {{-- Nouvelle grille asymétrique pour un design plus moderne --}}
        {{-- Sur grand écran, la grille a 3 colonnes et 2 lignes --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 lg:grid-rows-2 gap-8">

            @foreach ($latestNews as $news_item)

                {{-- ** LE PREMIER ARTICLE EST MIS EN AVANT ** --}}
                @if ($loop->first)
                    <div class="group lg:col-span-2 lg:row-span-2 bg-white rounded-2xl overflow-hidden shadow-md transition-all duration-400 ease-in-out hover:shadow-xl flex flex-col lg:flex-row">
                        {{-- Moitié gauche : Image --}}
                        <div class="h-64 lg:h-full lg:w-1/2 overflow-hidden">
                            <a href="{{ route('news.show', $news_item->slug) }}" class="block h-full">
                                <img src="{{ $news_item->image ? asset('storage/' . $news_item->image) : 'https://placehold.co/800x600/e2e8f0/475569?text=خبر' }}" 
                                     alt="{{ $news_item->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
                            </a>
                        </div>
                        {{-- Moitié droite : Contenu --}}
                        <div class="p-6 lg:p-8 lg:w-1/2 flex flex-col justify-center">
                            <div class="flex items-center gap-4 mb-4">
                                @if ($news_item->category)
                                    <div class="bg-green-100 text-green-600 py-1 px-3 rounded-full text-sm font-semibold">
                                        {{ $news_item->category->name }}
                                    </div>
                                @endif
                                <div class="text-slate-500 flex items-center text-sm gap-2">
                                    <i class="far fa-calendar"></i>
a                                    <span>
                                        @if ($news_item->published_at)
                                            {{ \Illuminate\Support\Carbon::parse($news_item->published_at)->diffForHumans() }}
                                        @else
                                            غير متوفر
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <h3 class="text-2xl lg:text-3xl font-bold mb-4 text-slate-800">
                                <a href="{{ route('news.show', $news_item->slug) }}" class="hover:text-green-600 transition-colors">
                                    {{ $news_item->title }}
                                </a>
                            </h3>
                            {{-- Extrait plus long --}}
                            <p class="text-slate-600 mb-6 text-base">
                                {{ \Illuminate\Support\Str::limit(strip_tags($news_item->content), 200) }}
                            </p>
                            <a href="{{ route('news.show', $news_item->slug) }}" class="flex items-center gap-2 text-green-600 font-semibold group-hover:text-green-700 self-start">
                                <span>اقرأ المزيد</span>
                                <i class="fas fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                {{-- ** LES AUTRES ARTICLES SONT PLUS PETITS ** --}}
                @else
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-md transition-all duration-400 ease-in-out hover:-translate-y-1.5 hover:shadow-xl flex flex-col">
                        <div class="h-48 overflow-hidden">
                            <a href="{{ route('news.show', $news_item->slug) }}" class="block h-full">
                                <img src="{{ $news_item->image ? asset('storage/' . $news_item->image) : 'https://placehold.co/600x400/e2e8f0/475569?text=خبر' }}" 
                                     alt="{{ $news_item->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-110">
                            </a>
                        </div>
                        <div class="p-5 flex flex-col flex-grow">
                            <div class="flex items-center gap-3 mb-3">
                                @if ($news_item->category)
                                    <div class="bg-green-100 text-green-600 py-1 px-2.5 rounded-full text-xs font-semibold">
                                        {{ $news_item->category->name }}
                                    </div>
                                @endif
                                <div class="text-slate-500 flex items-center text-xs gap-1.5">
                                    <i class="far fa-calendar"></i>
                                    <span>
                                        @if ($news_item->published_at)
                                            {{ \Illuminate\Support\Carbon::parse($news_item->published_at)->diffForHumans() }}
                                        @else
                                            غير متوفر
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <h3 class="text-lg font-bold mb-3 text-slate-800 flex-grow">
                                <a href="{{ route('news.show', $news_item->slug) }}" class="hover:text-green-600 transition-colors">
                                    {{ $news_item->title }}
                                </a>
                            </h3>
                            <a href="{{ route('news.show', $news_item->slug) }}" class="flex items-center gap-2 text-sm text-green-600 font-semibold group-hover:text-green-700 self-start">
                                <span>اقرأ المزيد</span>
                                <i class="fas fa-arrow-left transition-transform duration-300 group-hover:-translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                @endif
                
            @endforeach
        </div>
    </div>
</section>
@endif



@include('layouts.newsletter')  
@include('layouts.footer')  

        </body> 
        </html>