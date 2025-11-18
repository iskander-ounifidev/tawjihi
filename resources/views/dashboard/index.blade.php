

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Mon Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Liens CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
</head>
<body class="bg-slate-100 font-sans">




   <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        @include('layouts.partials.aside')

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-10 overflow-y-auto">
            <!-- Page Title/Header -->
        

            <!-- Page Content -->
            <div class="content">

        <!-- CONTENU PRINCIPAL -->
        
        <div class="space-y-8">
    
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Bonjour, {{ Auth::user()->name ?? 'Admin' }}! 👋</h1>
        <p class="mt-1.5 text-slate-500">Voici un aperçu de l'activité sur votre site.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <!-- News Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Actualités</p>
                <p class="text-4xl font-bold text-slate-800 mt-2">{{ $stats['news_count'] }}</p>
                <a href="{{ route('dashboard.news.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 mt-4 inline-block">Voir les actualités →</a>
            </div>
            <div class="h-12 w-12 flex items-center justify-center rounded-full bg-indigo-100">
                <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18V6.375c0-.621.504-1.125 1.125-1.125h3.375m-3.375 0h10.5m-10.5 0L6.75 4.125M15 7.5h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 18V6.375c0-.621.504-1.125 1.125-1.125h3.375M15 7.5L12 4.125m3 3L12 4.125" />
                </svg>
            </div>
        </div>
        <!-- Categories Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Catégories</p>
                <p class="text-4xl font-bold text-slate-800 mt-2">{{ $stats['categories_count'] }}</p>
                <a href="{{ route('dashboard.news_categories.index') }}" class="text-sm font-semibold text-cyan-600 hover:text-cyan-800 mt-4 inline-block">Gérer les catégories →</a>
            </div>
            <div class="h-12 w-12 flex items-center justify-center rounded-full bg-cyan-100">
                <svg class="w-6 h-6 text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                   <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /> <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
            </div>
        </div>
        <!-- FAQ Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex justify-between items-start">
            <div>
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">FAQ</p>
                <p class="text-4xl font-bold text-slate-800 mt-2">{{ $stats['faq_count'] }}</p>
                 <a href="{{ route('dashboard.faq.index') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-800 mt-4 inline-block">Modifier les FAQ →</a>
            </div>
            <div class="h-12 w-12 flex items-center justify-center rounded-full bg-amber-100">
                 <svg class="w-6 h-6 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        <!-- Chart -->
        <div class="lg:col-span-3 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="border-b border-slate-200 pb-4 mb-4">
                <h2 class="text-xl font-bold text-slate-700">Aperçu du contenu</h2>
                <p class="text-sm text-slate-500">Volume total par type de contenu.</p>
            </div>
            <div class="h-80"> {{-- Define a height for the chart container --}}
                <canvas id="contentChart"></canvas>
            </div>
        </div>

        <!-- Latest News -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200">
            <div class="p-6 border-b border-slate-200">
                <h2 class="text-xl font-bold text-slate-700">Dernières actualités</h2>
                <p class="text-sm text-slate-500">Les 5 derniers articles publiés.</p>
            </div>
            <div class="p-6 space-y-4">
                @forelse ($latestNews as $news_item)
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0 h-12 w-12 rounded-lg bg-slate-100 overflow-hidden">
                            @if($news_item->image)
                                <img class="h-full w-full object-cover" src="{{ asset('storage/' . $news_item->image) }}" alt="{{ $news_item->title }}">
                            @else
                                <div class="h-full w-full flex items-center justify-center">
                                    <svg class="h-6 w-6 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $news_item->title }}</p>
                            <p class="text-xs text-slate-500">{{ $news_item->created_at->diffForHumans() }} par {{ $news_item->author->name ?? 'Admin' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-500">
                        <p>Aucune activité récente.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>


@push('scripts')
{{-- Le script pour Chart.js est spécifique à cette page, on le charge donc ici --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('contentChart');
        if (!ctx) return;

        const statsData = @json($stats);

        new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Actualités', 'Catégories', 'FAQ'],
                datasets: [{
                    label: 'Nombre d\'entrées',
                    data: [
                        statsData.news_count, 
                        statsData.categories_count, 
                        statsData.faq_count
                    ],
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.7)',  // Indigo
                        'rgba(6, 182, 212, 0.7)',   // Cyan
                        'rgba(245, 158, 11, 0.7)'  // Amber
                    ],
                    borderColor: [
                        '#6366F1', // Indigo
                        '#06B6D4', // Cyan
                        '#F59E0B'  // Amber
                    ],
                    borderWidth: 1.5,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#e2e8f0', drawBorder: false }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { size: 14, weight: 'bold' },
                        bodyFont: { size: 12 },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                    }
                }
            }
        });
    });
</script>
@endpush
</div>
        </div>
    </div>


    <!-- SCRIPT CORRIGÉ POUR LE GRAPHIQUE -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('contentChart');
            
            // Sécurité : ne pas exécuter le script si le canvas n'existe pas
            if (!ctx) {
                return;
            }

            const statsData = @json($stats);

            new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Actualités', 'Catégories', 'FAQ'],
                    datasets: [{
                        label: 'Nombre d\'entrées',
                        data: [
                            statsData.news_count, 
                            statsData.categories_count, 
                            statsData.faq_count
                        ],
                        backgroundColor: [
                            'rgba(99, 102, 241, 0.7)',
                            'rgba(6, 182, 212, 0.7)',
                            'rgba(245, 158, 11, 0.7)'
                        ],
                        borderColor: [
                            'rgba(99, 102, 241, 1)',
                            'rgba(6, 182, 212, 1)',
                            'rgba(245, 158, 11, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // Permet au graphique de mieux s'adapter
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                // CORRECTION : C'est la manière la plus fiable d'assurer
                                // des pas entiers sur l'axe des Y.
                                stepSize: 1
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>