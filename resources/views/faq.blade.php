<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأسئلة الشائعة - توجيهي</title>
    <meta name="description" content="الأسئلة الشائعة حول التعليم في تونس على موقع توجيهي. إجابات لأكثر التساؤلات المطروحة حول المنظومة التعليمية التونسية.">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, تعليم, تونس, أسئلة شائعة, faq, التعليم التونسي">
    <meta property="og:title" content="الأسئلة الشائعة - توجيهي" />
    <meta property="og:description" content="الأسئلة الشائعة حول التعليم في تونس على موقع توجيهي. إجابات لأكثر التساؤلات المطروحة حول المنظومة التعليمية التونسية." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('logo-tawjihi.svg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        // Custom Tailwind Config
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb', // blue-600
                    },
                    fontFamily: {
                        'tajawal': ['Tajawal', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Tajawal', sans-serif; background-color: #f8fafc; }
        /* Cache la flèche par défaut de l'élément <details> */
        summary::-webkit-details-marker { display: none; }
        
        /* Styles pour les boutons de filtre */
        .faq-filter-btn {
            @apply py-2 px-5 rounded-full font-semibold transition bg-white text-slate-600 hover:bg-blue-100;
        }
        .faq-filter-btn.active {
            @apply bg-primary text-white shadow-md;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    @include('layouts.header')
    
    <main>
        <!-- Section d'en-tête et de recherche -->
        <section class="bg-gradient-to-br from-primary to-blue-500 text-white py-20 md:py-28">
            <div class="container mx-auto max-w-4xl px-4 text-center">
                <h1 class="text-3xl md:text-5xl font-extrabold mb-4">كيف يمكننا مساعدتك؟</h1>
                <p class="text-lg md:text-xl max-w-2xl mx-auto opacity-90 mb-8">ابحث في الأسئلة أو تصفح التصنيفات الأكثر شيوعًا أدناه.</p>
                <div class="relative max-w-2xl mx-auto">
                    {{-- CORRECTION: Ajout d'un ID pour le ciblage par JavaScript --}}
                    <input type="search" id="faq-search" placeholder="اكتب سؤالك هنا..." class="w-full py-4 pe-5 ps-12 text-slate-800 rounded-full border-0 shadow-lg focus:ring-4 focus:ring-white/50 outline-none">
                    <i class="fas fa-search absolute start-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl"></i>
                </div>
            </div>
        </section>
        
        <div class="container mx-auto max-w-4xl px-4 my-16">
            
            <!-- CORRECTION: Boutons de filtre générés dynamiquement -->
            <div class="flex justify-center flex-wrap gap-3 mb-12">
                <button class="faq-filter-btn active" data-category-id="all">الكل</button>
                @foreach ($categories as $category)
                    <button class="faq-filter-btn" data-category-id="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
            </div>

            <!-- CORRECTION: Liste des FAQ générée dynamiquement -->
            <div id="faq-list" class="space-y-4">
                @forelse ($faqs as $faq)
                    {{-- On ajoute la classe 'faq-item' et l'attribut data-category-id pour le JS --}}
                    <details class="faq-item group bg-white rounded-lg shadow-sm border border-slate-200" data-category-id="{{ $faq->categorie_faq_id }}">
                        <summary class="flex justify-between items-center p-5 cursor-pointer">
                            <h3 class="text-lg font-bold text-slate-800">{{ $faq->question }}</h3>
                            <div class="text-slate-400 transition-transform duration-300 group-open:rotate-180">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </summary>
                        <div class="px-5 pb-5 text-slate-600 leading-relaxed border-t border-slate-200">
                            {{-- Utiliser {!! !!} pour interpréter le HTML dans la réponse si nécessaire --}}
                            <div class="pt-4 prose max-w-none">{!! $faq->answer !!}</div>
                        </div>
                    </details>
                @empty
                    <div class="text-center py-10 bg-white rounded-lg shadow-sm">
                        <p class="text-lg text-slate-500">لا توجد أسئلة شائعة لعرضها حاليًا.</p>
                    </div>
                @endforelse

                {{-- AJOUT: Message qui s'affiche si aucun résultat ne correspond --}}
                <div id="no-results" class="hidden text-center py-10 bg-white rounded-lg shadow-sm">
                    <p class="text-lg font-semibold text-slate-700">لم يتم العثور على نتائج</p>
                    <p class="text-slate-500">حاول البحث بكلمات مختلفة أو تغيير التصنيف.</p>
                </div>
            </div>

            {{-- La pagination statique a été supprimée car le filtrage est en temps réel --}}
            
        </div>
    </main>

    @include('layouts.newsletter')
    @include('layouts.footer')

    <!-- ============================================= -->
    <!-- SCRIPT POUR LA RECHERCHE ET LE FILTRAGE EN TEMPS RÉEL -->
    <!-- ============================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('faq-search');
            const filterButtons = document.querySelectorAll('.faq-filter-btn');
            const faqItems = document.querySelectorAll('.faq-item');
            const noResultsMessage = document.getElementById('no-results');

            let currentCategory = 'all';

            function filterAndSearch() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                faqItems.forEach(item => {
                    const itemCategory = item.dataset.categoryId;
                    const itemText = item.textContent.toLowerCase();

                    // Condition 1: La catégorie correspond-elle ?
                    const categoryMatch = (currentCategory === 'all' || currentCategory === itemCategory);
                    // Condition 2: Le terme de recherche correspond-il ?
                    const searchMatch = itemText.includes(searchTerm);

                    // L'élément est visible seulement si les deux conditions sont vraies
                    if (categoryMatch && searchMatch) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Afficher ou cacher le message "aucun résultat"
                noResultsMessage.style.display = visibleCount === 0 ? 'block' : 'none';
            }

            // Événement pour la barre de recherche (à chaque fois qu'une touche est relâchée)
            searchInput.addEventListener('keyup', filterAndSearch);

            // Événement pour les boutons de filtre
            filterButtons.forEach(button => {
                button.addEventListener('click', function () {
                    // 1. Mettre à jour le style du bouton actif
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // 2. Mettre à jour la catégorie actuelle
                    currentCategory = this.dataset.categoryId;
                    
                    // 3. Lancer le filtre
                    filterAndSearch();
                });
            });
        });
    </script>
</body>
</html>