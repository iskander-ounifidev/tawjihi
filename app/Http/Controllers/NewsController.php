<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('category', 'author')->get();
        $categories = NewsCategory::all();
        $authors = User::all();
        return view('dashboard.news', compact('news', 'categories', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:news,slug',
            'content' => 'nullable',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'nullable|exists:news_categories,id',
            'author_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($validated);

        // Correction : rediriger vers la route dashboard.news.index
        return redirect()->route('dashboard.news.index')->with('success', 'Actualité ajoutée.');
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:news,slug,' . $news->id,
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'nullable|exists:news_categories,id',
            'author_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        // Correction : rediriger vers la route dashboard.news.index
        return redirect()->route('dashboard.news.index')->with('success', 'Actualité modifiée.');
    }

    public function destroy($id)
    {
        $news = \App\Models\News::findOrFail($id);
        $news->delete();
        // Correction : rediriger vers la route dashboard.news.index
        return redirect()->route('dashboard.news.index')
            ->with('success', 'Actualité supprimée avec succès.');
    }

     /**
     * Affiche la liste des actualités avec recherche, filtre et pagination.
     * C'est la fonction pour la partie publique du site.
     */ 

      public function publicIndex(Request $request)
    {
        // On commence une requête sur le modèle News
        $query = News::with('category', 'author')
                     // --- CORRECTIONS CI-DESSOUS ---
                     ->whereNotNull('published_at')      // 1. On ne montre que les articles qui ont une date de publication
                     ->where('published_at', '<=', now()); // 2. Et dont la date de publication n'est pas dans le futur

        // Gestion de la RECHERCHE
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        // Gestion du FILTRE PAR CATÉGORIE
        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }
        
        // Tri : les plus récents en premier
        $query->latest('published_at');

        // Pagination : on récupère les résultats paginés
        // withQueryString() permet de conserver les paramètres (?search=...&category=...) dans les liens de pagination
        $news = $query->paginate(9)->withQueryString();

        // On récupère toutes les catégories pour les afficher dans les boutons de filtre
        $categories = NewsCategory::all();

        // On retourne la vue avec les données
        return view('actualite', compact('news', 'categories'));
    }

    // N'oubliez pas cette méthode pour afficher le détail d'un article
  
    public function show($slug)
    {
        // On configure la locale pour que Carbon affiche les mois en arabe
        Carbon::setLocale('ar');

        // On récupère l'article demandé qui est publié
        $newsItem = News::with('category', 'author')
                        ->where('slug', $slug)
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now())
                        ->firstOrFail(); // Renvoie une erreur 404 si non trouvé ou non publié

        // On récupère des articles similaires (dans la même catégorie, sauf l'actuel)
        $relatedNews = collect(); // Crée une collection vide par défaut
        if ($newsItem->category) {
            $relatedNews = News::where('category_id', $newsItem->category_id)
                               ->where('id', '!=', $newsItem->id) // Exclure l'article actuel
                               ->whereNotNull('published_at')
                               ->where('published_at', '<=', now())
                               ->latest('published_at')
                               ->take(3) // On prend 3 articles
                               ->get();
        }

        // On retourne la vue avec l'article et les articles similaires
        return view('detail-news', compact('newsItem', 'relatedNews'));
    }


    public function Lastnews()
    {
        // Fonction pour récupérer les 3 dernières actualités publiées
        $latestNews = News::with('category') // Eager load la catégorie pour l'efficacité
                           ->whereNotNull('published_at') // S'assurer qu'elles sont publiées
                           ->where('published_at', '<=', now()) // S'assurer que la date n'est pas future
                           ->latest('published_at') // Trier par date de publication (la plus récente d'abord)
                           ->take(3) // Ne prendre que les 3 premières
                           ->get();
        
        // Vous pouvez ajouter d'autres données pour la page d'accueil ici

        return view('index', compact('latestNews')); // 'welcome' ou le nom de votre vue de page d'accueil
    }


}
