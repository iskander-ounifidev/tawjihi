<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المدونة - توجيهي</title>
    <meta name="description" content="اكتشف أحدث المقالات التعليمية، النصائح، والدروس حول التعليم في تونس. تابع مدونة توجيهي لأفضل محتوى تعليمي تونسي.">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, مدونة, تعليم, تونس, مقالات, نصائح, التعليم التونسي">
    <meta property="og:title" content="المدونة - توجيهي" />
    <meta property="og:description" content="اكتشف أحدث المقالات التعليمية، النصائح، والدروس حول التعليم في تونس. تابع مدونة توجيهي لأفضل محتوى تعليمي تونسي." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('logo-tawjihi.svg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Tajawal', 'sans-serif'] },
                }
            }
        }
    </script>
    <style>
        body { }
            font-family: 'Tajawal', sans-serif; 
            background-color: #f8fafc; /* bg-slate-50 */
        }
    </style>
</head>
<body class="text-slate-700">

@include('layouts.header') 
    
    <main>
        <!-- Page Header -->
        <section class="bg-white">
            <div class="container mx-auto max-w-7xl px-4 py-20 sm:py-24 text-center">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold mb-4 text-slate-900 tracking-tight">المدونة التعليمية</h1>
                <p class="text-lg text-slate-500 max-w-3xl mx-auto">أحدث المقالات، النصائح القيمة، والأخبار الحصرية لمرافقتك في رحلتك التعليمية نحو النجاح.</p>
            </div>
        </section>

        <!-- Main Content Area -->
        <div class="container mx-auto max-w-7xl px-4 my-16 sm:my-24">

            <!-- Dynamic Filter Pills -->
            <div class="flex justify-center flex-wrap gap-3 mb-16">
                <a href="{{ route('articles') }}" class="filter-btn {{ !request('category_id') ? 'active' : '' }}">الكل</a>
                @isset($categories)
                    @foreach ($categories as $category)
                        <a href="{{ route('articles', ['category_id' => $category->id]) }}" class="filter-btn {{ request('category_id') == $category->id ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                @endisset
            </div>

            @if ($posts->isNotEmpty())
                @php
                    // On sépare le premier article des autres
                    $featuredPost = $posts->first();
                    $otherPosts = $posts->skip(1);
                @endphp

                <!-- ********************************** -->
                <!--  Featured Post Section           -->
                <!-- ********************************** -->
                <section class="mb-20">
                    <a href="{{ route('articles.show', $featuredPost->slug) }}" class="group block relative">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 items-center bg-white rounded-3xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden">
                            <!-- Image -->
                            <div class="overflow-hidden h-64 lg:h-full">
                                <img src="{{ $featuredPost->image ? asset('storage/' . $featuredPost->image) : 'https://placehold.co/800x600/e2e8f0/334155?text=صورة' }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <!-- Content -->
                            <div class="p-8 md:p-12">
                                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4 leading-tight">{{ $featuredPost->title }}</h2>
                                <p class="text-slate-600 mb-8 leading-relaxed">{{ Str::limit($featuredPost->content, 220) }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 text-sm text-slate-500">
                                        <img src="{{ $featuredPost->author->avatar ?? 'https://placehold.co/40x40/e2e8f0/334155?text=صورة' }}" alt="{{ $featuredPost->author->name ?? 'مؤلف' }}" class="w-11 h-11 rounded-full object-cover border-2 border-slate-100">
                                        <div>
                                            <span class="font-bold text-slate-800">{{ $featuredPost->author->name ?? 'مؤلف غير معروف' }}</span>
                                            <div class="text-xs text-slate-400">{{ $featuredPost->created_at->format('d F Y') }}</div>
                                        </div>
                                    </div>
                                    <span class="hidden sm:inline-flex items-center font-semibold text-blue-600">
                                        اقرأ المزيد
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 transition-transform duration-300 group-hover:-translate-x-1" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <!-- "جديد" Badge -->
                        <div class="absolute top-6 right-6 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                            جديد
                        </div>
                    </a>
                </section>

                <!-- ************************************* -->
                <!--  Grid for Other Posts               -->
                <!-- ************************************* -->
                @if($otherPosts->isNotEmpty())
                    <div class="relative text-center mb-16">
                        <hr class="border-slate-200">
                        <h2 class="absolute -top-5 left-1/2 -translate-x-1/2 bg-slate-50 px-6 text-3xl font-bold text-slate-800">
                            مقالات أخرى
                        </h2>
                    </div>

                    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($otherPosts as $post)
                            <a href="{{ route('articles.show', $post->slug) }}" class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col overflow-hidden">
                                <div class="overflow-hidden aspect-video">
                                    <img src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/600x400/e2e8f0/334155?text=صورة' }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                </div>
                                <div class="p-6 flex flex-col flex-grow">
                                    @if ($post->categories->isNotEmpty())
                                        <span class="inline-block self-start bg-blue-100 text-blue-700 py-1 px-3 rounded-full text-xs font-semibold mb-3">{{ $post->categories->first()->name }}</span>
                                    @endif
                                    <h3 class="text-xl font-bold text-slate-800 mb-3 flex-grow group-hover:text-blue-600 transition-colors">{{ $post->title }}</h3>
                                    <p class="text-sm text-slate-500 mb-5">{{ Str::limit($post->content, 90) }}</p>
                                    <div class="flex items-center gap-3 text-sm text-slate-500 mt-auto pt-4 border-t border-slate-100">
                                        <img src="{{ $post->author->avatar ?? 'https://placehold.co/40x40/e2e8f0/334155?text=صورة' }}" alt="{{ $post->author->name ?? 'مؤلف' }}" class="w-9 h-9 rounded-full object-cover">
                                        <div>
                                            <span class="font-semibold text-slate-700">{{ $post->author->name ?? 'مؤلف غير معروف' }}</span>
                                            <span class="mx-1.5">·</span>
                                            <span>{{ $post->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </section>
                @endif

            @else
                <!-- Message if no articles are found -->
                <div class="text-center py-24">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" /></svg>
                    <h3 class="mt-2 text-lg font-medium text-slate-800">لا توجد مقالات</h3>
                    <p class="mt-1 text-slate-500">لا توجد مقالات لعرضها في الوقت الحالي. يرجى المحاولة مرة أخرى لاحقًا.</p>
                </div>
            @endif
            
            <!-- Pagination -->
            <div class="flex justify-center mt-20">
                {{-- Make sure your AppServiceProvider has Paginator::useBootstrap(); or similar --}}
                {{ $posts->withQueryString()->links() }}
            </div>
            
        </div>
    </main>

    {{-- @include('layouts.footer') --}}    
    
    <style>
      .filter-btn {
        @apply py-2.5 px-6 rounded-full font-semibold text-sm transition-all duration-300 bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 hover:border-slate-300;
      }
      .filter-btn.active {
        @apply bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-500/20;
      }
      
      /* Modern styling for Laravel's default pagination */
      nav[role="navigation"] > div:first-child {
        @apply hidden sm:block; /* Hide 'Showing x to y of z results' on small screens */
      }
      .pagination { 
        @apply flex items-center gap-1 sm:gap-2; 
      }
      .pagination .page-item a,
      .pagination .page-item span { 
        @apply flex items-center justify-center w-10 h-10 rounded-lg font-semibold text-sm transition-colors duration-200;
      }
      .pagination .page-item a {
        @apply text-slate-600 hover:bg-blue-100 hover:text-blue-600;
      }
      .pagination .page-item.active span { 
        @apply bg-blue-600 text-white shadow-md shadow-blue-500/30; 
      }
      .pagination .page-item.disabled span { 
        @apply bg-transparent text-slate-400 cursor-not-allowed; 
      }
    </style>

</body>
</html>