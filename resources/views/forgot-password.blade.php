 <!DOCTYPE html>
<html lang="fr"> <!-- Changé de "ar" à "fr" -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - Tawjihi TN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Utilisation de la police Inter pour un look moderne, cohérent avec le français -->
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style> 
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f7fafc; /* gris très clair */
        } 
    </style>
</head>
<body>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md">

            <!-- Logo ou nom du site -->
            <div class="mb-8 text-center">
                <a href="{{ route('home') }}" class="text-3xl font-bold text-indigo-600">Tawjihi TN</a>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200/80 p-6 sm:p-8">
                <div class="text-center">
                    <h2 class="text-2xl font-bold text-gray-900">Mot de passe oublié ?</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Aucun problème. Indiquez votre adresse e-mail ci-dessous et nous vous enverrons un lien pour le réinitialiser.
                    </p>
                </div>

                <!-- Message de statut (ex: lien envoyé avec succès) -->
                @if (session('status'))
                    <div class="mt-6 bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                        <span class="font-medium text-sm">{{ session('status') }}</span>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Adresse e-mail</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" 
                                   value="{{ old('email') }}" required autofocus
                                   placeholder="vous@exemple.com"
                                   autocomplete="email"
                                   class="block w-full rounded-md border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 transition-shadow duration-200">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm.86-10.24a.75.75 0 0 0-1.72 0l-1.888 5.665a.25.25 0 0 0 .24.325h4.516a.25.25 0 0 0 .24-.325L8.86 4.76Z" clip-rule="evenodd" /></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors duration-200">
                        Envoyer le lien de réinitialisation
                    </button>
                </form>

                <div class="mt-8 text-center text-sm">
                    <p class="text-gray-500">
                        Vous vous souvenez de votre mot de passe ?
                        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-500 hover:underline">
                            Se connecter
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>