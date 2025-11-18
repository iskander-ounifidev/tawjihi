 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شهادات الطلاب - تجارب تعليمية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Segoe UI', 'Tahoma', 'Geneva', 'Verdana', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans leading-relaxed min-h-screen">

    <div class="container max-w-7xl mx-auto px-4 py-36 sm:px-6 lg:px-8">
        @include('layouts.header')
        
        <!-- Grille de témoignages dynamique -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
            
            {{-- CORRECTION: Utilisation d'une boucle @forelse pour afficher les témoignages --}}
            @forelse ($testimonials as $testimonial)
                <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col h-full transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="flex-grow">
                        <i class="fa-solid fa-quote-left text-3xl text-indigo-500"></i>
                        {{-- Contenu du témoignage --}}
                        
                            {{ $testimonial->content }}
                        
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-200">
                        <div class="flex items-center gap-4">
                            {{-- Photo de l'étudiant avec une image de rechange --}}
                            <img src="{{ $testimonial->student_photo ? asset('storage/' . $testimonial->student_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial->student_name) . '&background=random' }}" 
                                 alt="{{ $testimonial->student_name }}" 
                                 class="w-14 h-14 rounded-full object-cover">
                            <div>
                                {{-- Nom de l'étudiant --}}
                                <p class="font-bold text-slate-900">{{ $testimonial->student_name }}</p>
                                
                                {{-- Domaine et niveau (s'ils existent) --}}
                                @if($testimonial->orientation_field || $testimonial->level)
                                    <p class="text-sm text-slate-500">
                                        {{ $testimonial->orientation_field }}
                                        @if($testimonial->orientation_field && $testimonial->level) - @endif
                                        {{ $testimonial->level }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Message affiché si aucun témoignage n'est publié --}}
                <div class="lg:col-span-2 xl:col-span-3 text-center py-16 bg-white rounded-2xl shadow-lg">
                    <i class="fas fa-comment-slash fa-3x text-slate-300 mb-4"></i>
                    <h3 class="text-xl font-bold text-slate-700">لا توجد شهادات لعرضها حاليًا</h3>
                    <p class="text-slate-500 mt-2">يرجى العودة لاحقًا للاطلاع على تجارب طلابنا.</p>
                </div>
            @endforelse
            
        </div>
        
        <!-- Section statistiques (peut rester statique) -->
        <div class="my-20 flex flex-col md:flex-row justify-around items-center text-center text-white bg-gradient-to-r from-slate-800 to-indigo-700 rounded-2xl p-10 shadow-xl">
            <div class="p-5"><div class="text-5xl font-bold mb-2">95%</div><div class="text-xl opacity-90">رضا الطلاب</div></div>
            <div class="p-5"><div class="text-5xl font-bold mb-2">1500+</div><div class="text-xl opacity-90">طالب مسجل</div></div>
            <div class="p-5"><div class="text-5xl font-bold mb-2">98%</div><div class="text-xl opacity-90">توظيف الخريجين</div></div>
            <div class="p-5"><div class="text-5xl font-bold mb-2">50+</div><div class="text-xl opacity-90">برنامج تعليمي</div></div>
        </div>
        
       
    </div>

     @include('layouts.newsletter')
        @include('layouts.footer')
</body>
</html>