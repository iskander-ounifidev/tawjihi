<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\NewsletterSubscriberController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsCategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CategorieFaqController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\HomeController ;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

// Page d'accueil 

Route::get('/', [HomeController::class, 'index'])->name('home');

// 
// 
// // Authentification
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    if (auth()->attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard.index'));
    }
    return back()->withErrors(['email' => 'Identifiants invalides.'])->withInput();
})->name('login.attempt');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// Mot de passe oublié et reset
Route::get('/forgot-password', fn() => view('forgot-password'))->name('password.request');
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    $status = Password::sendResetLink($request->only('email'));
    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->name('password.email');
Route::get('/reset-password/{token}', function ($token) {
    $email = request('email');
    return view('reset-password', compact('token', 'email'));
})->name('password.reset');
Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|confirmed|min:8',
    ]);
    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
            ])->setRememberToken(Str::random(60));
            $user->save();
        }
    );
    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// Pages publiques

Route::get('actualite', [NewsController::class, 'publicIndex'])->name('actualite');
Route::get('/faq', [FaqController::class, 'publicIndex'])->name('faq');
Route::get('/testimonials', [TestimonialController::class, 'publicIndex'])->name('testimonials');
Route::view('calcule-score', 'calcule-score')->name('calcule-score');
Route::view('news/{slug}', 'detail-news')->name('news.show');

// Dashboard principal
Route::get('/dashboard', function () {
    $stats = [
        'news_count' => \App\Models\News::count(),
        'categories_count' => \App\Models\NewsCategory::count(),
        'faq_count' => \App\Models\Faq::count(),
    ];
    $latestNews = \App\Models\News::with('author')->latest()->take(5)->get();
    return view('dashboard.index', compact('stats', 'latestNews'));
})->middleware('auth')->name('dashboard.index');

// Slides (CRUD complet public ET dashboard)
// Route publique pour /sliders/{slider} (show, edit, update, destroy, etc.)

// Dashboard routes group
Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
    // Utilisateurs
    Route::resource('users', UserController::class);

    // Catégories
    // CORRECTION : Assurez-vous que cette ligne existe SANS options ->names() ou ->only()
    Route::resource('categories', CategoryController::class);
Route::resource('sliders', SliderController::class);

    // Slides sous dashboard
    Route::resource('slide', SliderController::class)
        ->names([
            'index' => 'slide.index',
            'create' => 'slide.create',
            'store' => 'slide.store',
            'show' => 'slide.show',
            'edit' => 'slide.edit',
            'update' => 'slide.update',
            'destroy' => 'slide.destroy',
        ]);

    // Articles (posts)
    Route::get('post', [PostController::class, 'index'])->name('post');
    // FAQ
    Route::resource('faq', FaqController::class)
        ->except(['show', 'create', 'edit'])
        ->names('faq'); // Assigner explicitement les noms (ex: dashboard.faq.index)

    // Newsletter
    Route::get('newsletter', [NewsletterSubscriberController::class, 'index'])->name('newsletter');
    Route::post('newsletter', [NewsletterSubscriberController::class, 'store'])->name('newsletter.store');
    Route::delete('newsletter/{newsletter_subscriber}', [NewsletterSubscriberController::class, 'destroy'])->name('newsletter.destroy');

    // Contacts
    Route::get('contacts', [ContactController::class, 'index'])->name('contacts');
    Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    // Catégories de news
    Route::get('news_categories', [NewsCategoryController::class, 'index'])->name('news_categories.index');
    Route::post('news_categories', [NewsCategoryController::class, 'store'])->name('news_categories.store');
    Route::put('news_categories/{news_category}', [NewsCategoryController::class, 'update'])->name('news_categories.update');
    Route::delete('news_categories/{news_category}', [NewsCategoryController::class, 'destroy'])->name('news_categories.destroy');

    // News
    Route::get('news', [NewsController::class, 'index'])->name('news.index');
    Route::post('news', [NewsController::class, 'store'])->name('news.store');
    Route::put('news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

    // Catégories FAQ
    Route::get('categorie_faq', [CategorieFaqController::class, 'index'])->name('categorie_faq.index');
    Route::post('categorie_faq', [CategorieFaqController::class, 'store'])->name('categorie_faq.store');
    Route::put('categorie_faq/{categorie_faq}', [CategorieFaqController::class, 'update'])->name('categorie_faq.update');
    Route::delete('categorie_faq/{categorie_faq}', [CategorieFaqController::class, 'destroy'])->name('categorie_faq.destroy');

    // Témoignages
    Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials');
    Route::post('testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::put('testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // Catégorie FAQ (resource sans show/create/edit)
    Route::resource('categorie-faq', CategorieFaqController::class)
        ->except(['show', 'create', 'edit']);
});

// Articles (posts) CRUD public (si besoin, sinon à retirer)
// La route ressource crée déjà les routes pour store, show, update, destroy, etc.
// y compris la route 'posts.show' qui pointe vers /posts/{post}
Route::resource('posts', PostController::class)->except(['index']);

// Afficher tous les posts avec filtre et pagination (pour la page articles)
Route::get('/articles', [PostController::class, 'all'])->name('articles');

// Afficher la fiche d'un post via /articles/{slug}
// La route 'posts.show' est déjà définie par la ressource ci-dessus.
// Nous utilisons ici un nom différent pour éviter les conflits.
Route::get('/articles/{slug}', [PostController::class, 'show'])->name('articles.show');
Route::get('actualite/{slug}', [NewsController::class, 'show'])->name('news.show');
// Correction ici :
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Ajoutez cette ligne pour permettre l'accès GET à la page contact
Route::view('/contact', 'contact')->name('contact');


