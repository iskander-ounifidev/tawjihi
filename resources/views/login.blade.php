<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - توجيهي</title>
    <meta name="description" content="Connectez-vous à votre compte توجيهي pour accéder à toutes les fonctionnalités éducatives et actualités en Tunisie.">
    <meta name="keywords" content="توجيه, توجيهي, tawjihi, tawjihi.tn, connexion, login, تعليم, تونس, التعليم التونسي">
    <meta property="og:title" content="Connexion - توجيهي" />
    <meta property="og:description" content="Connectez-vous à votre compte توجيهي pour accéder à toutes les fonctionnalités éducatives و actualités en Tunisie." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('logo-tawjihi.svg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-tawjihi.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background-color: #f8fafc; }
        .tunisia-flag { width: 40px; height: 40px; background: linear-gradient(90deg, #e70013 0%, #e70013 35%, #ffffff 35%, #ffffff 65%, #e70013 65%, #e70013 100%); border-radius: 50%; }
    </style>
</head>
<body>
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="mb-8 flex flex-col items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-x-3">
                   <img src="{{ asset('logo-tawjihi.svg') }}" alt="Tawjihi Logo" class="h-10 w-10">
                    <h1 class="text-2xl font-bold text-blue-600">توجيه</h1>
                </a>
            </div>

            <!-- Carte de connexion -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200/80 p-6 sm:p-8">
                <h2 class="text-2xl font-bold text-center text-slate-800 mb-6">Connexion à votre compte</h2>

                <!-- Affichage des erreurs de validation globales -->
                @if ($errors->any())
                    <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-4 text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <!-- Champ E-mail -->
                    <div>
                        <label for="email" class="block text-sm font-semibold mb-2 text-slate-700">Adresse e-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                               class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500/50 focus:ring-2 outline-none transition">
                    </div>

                    <!-- Champ Mot de passe -->
                    <div>
                        <label for="password" class="block text-sm font-semibold mb-2 text-slate-700">Mot de passe</label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500/50 focus:ring-2 outline-none transition">
                    </div>

                    <!-- Options (Se souvenir de moi & Mot de passe oublié) -->
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-x-2">
                            <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <label for="remember" class="text-slate-600">Se souvenir de moi</label>
                        </div>
                        
                    </div>

                    <!-- Bouton de soumission -->
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors duration-300 shadow-lg shadow-blue-500/30">
                        Connexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>