{{-- ...entête HTML, <head> etc... --}}
<div class="container mx-auto max-w-6xl px-4 my-16">

    <!-- Filter Pills -->
    <div class="flex justify-center flex-wrap gap-3 mb-12">
        <a href="{{ route('posts.all') }}" class="filter-btn {{ request('category_id') ? '' : 'active' }}">الكل</a>
        @foreach($categories as $category)
            <a href="{{ route('posts.all', ['category_id' => $category->id]) }}"
               class="filter-btn {{ request('category_id') == $category->id ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <!-- Featured Post Section -->
    @if($posts->count())
        @php $featured = $posts->first(); @endphp
        <section class="mb-16">
            <a href="{{ route('posts.show', $featured->id) }}" class="group grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-white p-6 rounded-3xl shadow-lg hover:shadow-2xl transition-shadow duration-300">
                <div class="overflow-hidden rounded-2xl">
                    <img src="{{ $featured->image_url ?? 'https://via.placeholder.com/800x600' }}" alt="{{ $featured->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
                <div>
                    @if($featured->categories->count())
                        <span class="inline-block bg-blue-100 text-blue-700 py-1 px-4 rounded-full text-sm font-semibold mb-4">
                            {{ $featured->categories->first()->name }}
                        </span>
                    @endif
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4 leading-snug">{{ $featured->title }}</h2>
                    <p class="text-slate-600 mb-6">{{ \Illuminate\Support\Str::limit(strip_tags($featured->content), 150) }}</p>
                    <div class="flex items-center gap-3 text-sm text-slate-500">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Author" class="w-10 h-10 rounded-full">
                        <div>
                            <span class="font-bold text-slate-800">{{ $featured->author->name ?? 'N/A' }}</span>
                            <span class="mx-1.5">·</span>
                            <span>{{ $featured->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </a>
        </section>
    @endif

    <!-- Regular Blog Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($posts->skip(1) as $post)
            <a href="{{ route('posts.show', $post->id) }}" class="group bg-white p-5 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col">
                <div class="overflow-hidden rounded-xl mb-5">
                    <img src="{{ $post->image_url ?? 'https://via.placeholder.com/600x400' }}" alt="{{ $post->title }}" class="w-full h-full object-cover aspect-[4/3] transition-transform duration-500 group-hover:scale-105">
                </div>
                <div class="flex flex-col flex-grow">
                    @if($post->categories->count())
                        <span class="inline-block self-start bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-semibold mb-3">
                            {{ $post->categories->first()->name }}
                        </span>
                    @endif
                    <h3 class="text-xl font-bold text-slate-800 mb-2 flex-grow">{{ $post->title }}</h3>
                    <div class="text-xs text-slate-500 mt-auto">{{ $post->created_at->format('d M Y') }}</div>
                </div>
            </a>
        @endforeach
    </section>

    <!-- Pagination -->
    <div class="flex justify-center mt-16">
        {{ $posts->withQueryString()->links() }}
    </div>
</div>
{{-- ...footer, scripts, etc... --}}
