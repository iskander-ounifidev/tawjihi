<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ================= SEO & Social Meta Tags ================= -->
    <title>{{ $post->title }} - مدونة توجيهي</title>
    <meta name="description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, {{ $post->categories->pluck('name')->implode(', ') }}, {{ $post->title }}">
    <meta name="author" content="{{ $post->author->name ?? 'فريق توجيهي' }}">
    <link rel="canonical" href="{{ route('articles.show', $post->slug) }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ route('articles.show', $post->slug) }}">
    <meta property="og:title" content="{{ $post->title }} - مدونة توجيهي">
    <meta property="og:description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta property="og:image" content="{{ $post->image ? asset('storage/' . $post->image) : asset('logo-tawjihi.svg') }}">
    <meta property="article:published_time" content="{{ $post->created_at->toIso8601String() }}">
    <meta property="article:author" content="{{ $post->author->name ?? 'فريق توجيهي' }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ route('articles.show', $post->slug) }}">
    <meta property="twitter:title" content="{{ $post->title }} - مدونة توجيهي">
    <meta property="twitter:description" content="{{ Str::limit(strip_tags($post->content), 160) }}">
    <meta property="twitter:image" content="{{ $post->image ? asset('storage/' . $post->image) : asset('logo-tawjihi.svg') }}">

    <!-- JSON-LD Structured Data (Excellent for Google Rich Snippets) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "headline": "{{ $post->title }}",
      "image": "{{ $post->image ? asset('storage/' . $post->image) : asset('default-image.jpg') }}",
      "author": {
        "@type": "Person",
        "name": "{{ $post->author->name ?? 'فريق التعليم التونسي' }}"
      },
      "publisher": {
        "@type": "Organization",
        "name": "التعليم التونسي",
        "logo": {
          "@type": "ImageObject",
          "url": "{{ asset('path/to/your/logo.png') }}"
        }
      },
      "datePublished": "{{ $post->created_at->toIso8601String() }}",
      "dateModified": "{{ $post->updated_at->toIso8601String() }}",
      "description": "{{ Str::limit(strip_tags($post->content), 160) }}"
    }
    </script>
    <!-- ================= End SEO Meta Tags ================= -->

    <!-- Tailwind CSS & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { 
                extend: { 
                    fontFamily: { sans: ['Tajawal', 'sans-serif'] } 
                } 
            },
            plugins: [
                require('@tailwindcss/typography'), // For elegant article text styling
            ],
        }
    </script>
    <style> 
        body { 
            font-family: 'Tajawal', sans-serif; 
            background-color: #f8fafc; /* bg-slate-50 */
        } 
    </style>
</head>
<body class="text-slate-700">

    {{-- @include('layouts.header') --}}

    <main>
        <div class="bg-white">
            <div class="container mx-auto px-4">
                <!-- Article Header -->
                <header class="max-w-4xl mx-auto pt-20 pb-12 text-center">
                    <!-- Categories -->
                    <div class="mb-5 flex justify-center items-center gap-3">
                        @foreach ($post->categories as $category)
                            <a href="{{ route('articles', ['category_id' => $category->id]) }}" class="inline-block bg-blue-100 text-blue-800 py-1.5 px-4 rounded-full text-sm font-semibold hover:bg-blue-200 transition-colors">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                    <!-- Title -->
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6 leading-tight tracking-tight">{{ $post->title }}</h1>
                    <!-- Author & Date -->
                    <div class="flex items-center justify-center gap-4 text-slate-500 py-5">
                        <div class="flex items-center gap-4">
                            <img src="{{ $post->author->avatar ?? 'https://placehold.co/48x48/e2e8f0/334155?text=A' }}" alt="{{ $post->author->name ?? 'مؤلف' }}" class="w-12 h-12 rounded-full object-cover">
                            <div class="text-right">
                                <p class="font-bold text-slate-800">{{ $post->author->name ?? 'مؤلف غير معروف' }}</p>
                                <p class="text-sm">{{ $post->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </header>
            </div>
        </div>

        <div class="container mx-auto px-4">
            <article>
                <!-- Featured Image -->
                @if ($post->image)
                    <figure class="max-w-5xl mx-auto -mt-12 sm:-mt-16 mb-12">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-auto rounded-2xl shadow-xl">
                    </figure>
                @endif

                <!-- Article Content -->
                <div class="prose prose-lg max-w-3xl mx-auto prose-p:leading-relaxed prose-headings:font-bold prose-headings:text-slate-900 prose-a:text-blue-600 prose-a:font-semibold hover:prose-a:text-blue-800 prose-a:transition-colors prose-img:rounded-lg prose-img:shadow-md">
                    {!! $post->content !!}
                </div>
            </article>

            <!-- Related Articles Section -->
            @if ($relatedPosts->isNotEmpty())
            <section class="max-w-7xl mx-auto mt-20 sm:mt-24 pt-16">
                <div class="relative text-center mb-16">
                    <hr class="border-slate-200">
                    <h2 class="absolute -top-5 left-1/2 -translate-x-1/2 bg-slate-50 px-6 text-3xl font-bold text-slate-800">
                        مقالات ذات صلة
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($relatedPosts as $relatedPost)
                        {{-- Using the consistent card component from the main blog page --}}
                        <a href="{{ route('articles.show', $relatedPost->slug) }}" class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col overflow-hidden">
                            <div class="overflow-hidden aspect-video">
                                <img src="{{ $relatedPost->image ? asset('storage/' . $relatedPost->image) : 'https://placehold.co/600x400/e2e8f0/334155?text=صورة' }}" alt="{{ $relatedPost->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-6 flex flex-col flex-grow">
                                <h3 class="text-xl font-bold text-slate-800 mb-3 flex-grow group-hover:text-blue-600 transition-colors">{{ $relatedPost->title }}</h3>
                                <p class="text-sm text-slate-500 mb-5">{{ Str::limit($relatedPost->content, 90) }}</p>
                                <div class="flex items-center gap-3 text-sm text-slate-500 mt-auto pt-4 border-t border-slate-100">
                                    <img src="{{ $relatedPost->author->avatar ?? 'https://placehold.co/40x40/e2e8f0/334155?text=صورة' }}" alt="{{ $relatedPost->author->name ?? 'مؤلف' }}" class="w-9 h-9 rounded-full object-cover">
                                    <div>
                                        <span class="font-semibold text-slate-700">{{ $relatedPost->author->name ?? 'مؤلف غير معروف' }}</span>
                                        <span class="mx-1.5">·</span>
                                        <span>{{ $relatedPost->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
            @endif
        </div>
    </main>
    
    <div class="py-12"></div> {{-- Spacer for footer --}}

    {{-- @include('layouts.footer') --}}
</body>
</html>