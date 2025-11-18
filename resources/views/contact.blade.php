<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - توجيهي</title>
    <meta name="description" content="تواصل مع فريق توجيهي لأي استفسار أو اقتراح حول التعليم في تونس. نحن هنا لمساعدتك في كل ما يخص المنظومة التعليمية التونسية.">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, اتصل بنا, تعليم, تونس, تواصل, التعليم التونسي">
    <meta property="og:title" content="اتصل بنا - توجيهي" />
    <meta property="og:description" content="تواصل مع فريق توجيهي لأي استفسار أو اقتراح حول التعليم في تونس. نحن هنا لمساعدتك في كل ما يخص المنظومة التعليمية التونسية." />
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
                        'primary-dark': '#1d4ed8', // blue-700
                    },
                    fontFamily: {
                        'tajawal': ['Tajawal', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            /* Ajout d'un arrière-plan subtil pour un look plus moderne */
            background-color: #f7f8fa; 
        }
        .form-input {
            @apply w-full bg-slate-100 border-2 border-transparent rounded-lg py-3 px-4 text-slate-800 transition duration-300;
            @apply focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent focus:bg-white;
        }
    </style>
</head>
<body class="text-slate-800">

    @include('layouts.header')   

    <!-- Conteneur principal avec espacement vertical -->
    <main class="py-16 md:py-24">
        <div class="container mx-auto max-w-6xl px-4">
            
            <!-- En-tête de la page, plus aéré -->
            <div class="text-center mb-12 md:mb-16">
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-3">تواصل معنا</h1>
                <p class="text-lg text-slate-500 max-w-2xl mx-auto">نحن هنا للإجابة على جميع أسئلتكم. لا تترددوا في مراسلتنا.</p>
            </div>

            <!-- Modern, two-card layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
                
                <!-- Left Card: The Form -->
                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">أرسل لنا رسالة</h2>
                    <form id="contactForm" class="space-y-6" action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div id="formAlert" class="hidden"></div>
                        {{-- Affichage des messages de succès --}}
                        @if(session('success'))
                            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                                {{ session('success') }}
                            </div>
                        @endif
                        {{-- Affichage des erreurs de validation --}}
                        @if($errors->any())
                            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                                <ul class="list-disc list-inside text-sm">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="font-semibold text-slate-700 sr-only">الاسم الكامل</label>
                                <input type="text" id="name" name="name" placeholder="الاسم الكامل" class="form-input">
                            </div>
                            <div>
                                <label for="email" class="font-semibold text-slate-700 sr-only">البريد الإلكتروني</label>
                                <input type="email" id="email" name="email" placeholder="البريد الإلكتروني" class="form-input">
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="font-semibold text-slate-700 sr-only">الموضوع</label>
                            <input type="text" id="subject" name="subject" placeholder="الموضوع" class="form-input">
                        </div>
                        <div>
                            <label for="message" class="font-semibold text-slate-700 sr-only">رسالتك</label>
                            <textarea id="message" name="message" rows="5" placeholder="اكتب رسالتك هنا..." class="form-input"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="w-full bg-primary text-white px-6 py-3.5 rounded-lg font-bold hover:bg-primary-dark focus:outline-none focus:ring-4 focus:ring-primary/40 transition-all duration-300 flex items-center justify-center gap-3 text-lg" id="submitBtn">
                                <span>إرسال الرسالة</span>
                                <i class="fas fa-arrow-left"></i>
                            </button>
                        </div>
                    </form>
                    {{-- 
                        Si vous souhaitez afficher la page contact via GET, 
                        assurez-vous que la route GET /contact existe dans web.php :
                        Route::view('/contact', 'contact')->name('contact');
                        Et utilisez bien route('contact.store') pour le POST.
                    --}}
                </div>

                <!-- Right Card: Contact Info & Map (Redesigned) -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 text-white rounded-2xl p-8 md:p-10 flex flex-col">
                    <h2 class="text-2xl font-bold mb-2">معلومات التواصل</h2>
                    <p class="text-slate-300 mb-8">يمكنك أيضًا التواصل معنا مباشرة عبر القنوات التالية.</p>
                    
                    <div class="space-y-6 flex-grow">
                        <a href="tel:+21671123456" class="flex items-center gap-4 group">
                            <i class="fas fa-phone-alt text-2xl text-primary w-8 text-center transition-transform group-hover:scale-110"></i>
                            <div>
                                <h4 class="font-semibold">الهاتف</h4>
                                <p class="text-slate-300 group-hover:text-white transition" dir="ltr">+216 52308317</p>
                            </div>
                        </a>
                        <a href="mailto:info@edutunis.tn" class="flex items-center gap-4 group">
                            <i class="fas fa-envelope text-2xl text-primary w-8 text-center transition-transform group-hover:scale-110"></i>
                            <div>
                                <h4 class="font-semibold">البريد الإلكتروني</h4>
                                <p class="text-slate-300 group-hover:text-white transition">hello@tawjihi.tn</p>
                            </div>
                        </a>
                        
                    </div>
                    
                    <!-- Map -->
                   
                </div>

            </div>
        </div>
    </main>

    @include('layouts.newsletter')
    @include('layouts.footer') 
    
    <!-- LE SCRIPT JAVASCRIPT EST CONSERVÉ TEL QUEL CAR IL EST DÉJÀ EXCELLENT -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactForm');
            const alertBox = document.getElementById('formAlert');
            const submitBtn = document.getElementById('submitBtn');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    // ... (le reste de votre script est parfait)
                    alertBox.classList.add('hidden');
                    submitBtn.disabled = true;
                    const originalContent = submitBtn.innerHTML;
                    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i><span>جاري الإرسال...</span>`;

                    fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value },
                        body: new FormData(form)
                    })
                    .then(async response => {
                        submitBtn.disabled = false;
                        if (response.ok) {
                            form.reset();
                            submitBtn.innerHTML = `<i class="fas fa-check"></i><span>تم الإرسال بنجاح</span>`;
                            alertBox.className = "mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg";
                            alertBox.innerText = "تم إرسال رسالتك بنجاح!";
                            alertBox.classList.remove('hidden');
                            setTimeout(() => {
                                submitBtn.innerHTML = originalContent;
                                alertBox.classList.add('hidden');
                            }, 3000);
                        } else {
                            const data = await response.json();
                            let msg = data.message || 'حدث خطأ. يرجى التحقق من البيانات المدخلة.';
                            if (data.errors) { msg = Object.values(data.errors).flat().join(' '); }
                            alertBox.className = "mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg";
                            alertBox.innerText = msg;
                            alertBox.classList.remove('hidden');
                            submitBtn.innerHTML = originalContent;
                        }
                    })
                    .catch(() => {
                        submitBtn.disabled = false;
                        alertBox.className = "mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg";
                        alertBox.innerText = "تعذر الاتصال بالخادم. يرجى المحاولة مرة أخرى.";
                        alertBox.classList.remove('hidden');
                        submitBtn.innerHTML = originalContent;
                    });
                });
            }
        });
    </script>
</body>
</html>