<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:posts,slug',
            'content' => 'nullable',
            'image' => 'nullable|image|max:2048',
            'author_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date',
            'categories' => 'array'
        ]);

        if (empty($validated['author_id'])) {
            $validated['author_id'] = auth()->id();
        }

        // Gérer l'upload de l'image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($validated['image']);
        }

        $post = Post::create($validated);
        if ($request->has('categories')) {
            $post->categories()->sync($request->categories);
        }

        // Redirection vers la liste des articles avec message de succès
        return redirect()->route('dashboard.post')
            ->with('success', 'Article créé avec succès.');
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:posts,slug,' . $post->id,
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'author_id' => 'nullable|exists:users,id',
            'published_at' => 'nullable|date',
            'categories' => 'array'
        ]);

        if (empty($validated['author_id'])) {
            $validated['author_id'] = $post->author_id;
        }

        // Gérer l'upload de l'image (remplace l'ancienne si nouvelle image)
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        } else {
            unset($validated['image']);
        }

        $post->update($validated);
        $post->categories()->sync($request->categories ?? []);

        // Redirection vers la liste des articles avec message de succès
        return redirect()->route('dashboard.post')
            ->with('success', 'Article mis à jour avec succès.');
    }

    public function index()
    {
        // Pagination pour la liste des articles dans le dashboard
        $posts = Post::with('author', 'categories')->orderByDesc('created_at')->paginate(15);
        $categories = Category::all();
        return view('dashboard.post', compact('posts', 'categories'));
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('dashboard.post')
            ->with('success', 'Article supprimé avec succès.');
    }

    /**
     * Afficher tous les posts avec filtre par catégorie et pagination.
     */


    public function all(Request $request)
    {
        // Récupérer toutes les catégories pour l'affichage des filtres
        $categories = Category::all();

        // Préparer la requête des posts avec les relations (simule les LEFT JOIN)
        $query = Post::with(['author', 'categories']);

        // Filtrer par catégorie si demandée
        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        // Pagination avec 10 éléments par page, triés par date de création
        $posts = $query->orderByDesc('created_at')->paginate(10);

        // Retourner la vue avec les posts ET les catégories
        return view('articles', compact('posts', 'categories'));
    }

    public function show($slug)
    {
        // Récupérer l'article principal par son slug, sans condition de publication.
        // Cela permet de prévisualiser les brouillons.
        $post = Post::with('author', 'categories')
                    ->where('slug', $slug)
                    ->firstOrFail(); // Renvoie une erreur 404 si le slug n'existe pas

        // Récupérer les IDs des catégories de l'article actuel
        $categoryIds = $post->categories->pluck('id');

        // Récupérer les articles connexes (partageant au moins une catégorie)
        $relatedPosts = Post::with('author', 'categories')
            ->where('id', '!=', $post->id) // Exclure l'article actuel
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now()) // S'assurer qu'ils sont publiés
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('id', $categoryIds);
            })
            ->orderByDesc('created_at')
            ->take(3) // Limiter le nombre d'articles connexes
            ->get();

        return view('detail-article', compact('post', 'relatedPosts'));
    }
 public function LastPost()
    {
         // Fonction pour récupérer les 3 derniers articles publiés
        $latestPosts = Post::with('categories') // Eager load les catégories
                           ->whereNotNull('published_at') // Doit avoir une date de publication
                           ->where('published_at', '<=', now()) // Ne pas afficher les articles futurs
                           ->latest('published_at') // Trier par date (le plus récent en premier)
                           ->take(3) // On ne prend que les 3 premiers
                           ->get();
        
        // La vue 'welcome' (ou votre page d'accueil) reçoit la variable $latestPosts
        return view('index', compact('latestPosts'));
    }

}