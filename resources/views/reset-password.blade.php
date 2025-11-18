<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور - التعليم التونسي</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Tajawal', sans-serif; background-color: #f8fafc; } </style>
</head>
<body>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md">

            <div class="mb-8 text-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">التعليم التونسي</a>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-slate-200/80 p-6 sm:p-8">
                <h2 class="text-2xl font-bold text-center text-slate-800 mb-6">إعادة تعيين كلمة المرور</h2>
                
                <form method="POST" action="" class="space-y-6">
                    @csrf

                    <!-- Token de réinitialisation (obligatoire et caché) -->
                    <input type="hidden" name="token" value="">

                    <!-- E-mail -->
                    <div>
                        <label for="email" class="block text-sm font-semibold mb-2 text-slate-700">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" value="" required
                               class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg bg-slate-200 text-slate-500 cursor-not-allowed" readonly>
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nouveau Mot de passe -->
                    <div>
                        <label for="password" class="block text-sm font-semibold mb-2 text-slate-700">كلمة المرور الجديدة</label>
                        <input type="password" name="password" id="password" required autofocus
                               class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500/50 focus:ring-2 outline-none transition">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirmation du Mot de passe -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold mb-2 text-slate-700">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg bg-slate-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500/50 focus:ring-2 outline-none transition">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                        إعادة تعيين كلمة المرور
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>