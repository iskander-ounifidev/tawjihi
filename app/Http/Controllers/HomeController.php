<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\News;
// N'oubliez pas les autres imports si vous en avez besoin
// use App\Models\NewsCategory; 
// use App\Models\User;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil en récupérant toutes les données nécessaires.
     */
   public function index()
{
    // 1. Récupérer les 5 derniers articles publiés, triés par date de création
 $latestPosts = Post::with('categories')
                   ->whereNull('published_at')      // Le commentaire ici est trompeur
                   ->latest('created_at')
                   ->take(5)
                   ->get();
    // 2. Récupérer les 5 dernières actualités publiées, triées par date de création
    $latestNews = News::with('category')
                      ->whereNotNull('published_at')      // On garde la logique de publication
                      ->where('published_at', '<=', now())
                      ->latest('created_at')              // <-- CHANGEMENT : Tri par 'created_at'
                      ->take(5)                           // <-- CHANGEMENT : On en prend 5
                      ->get();

    // 3. Retourner la vue avec les deux variables mises à jour
    return view('index', [
        'latestPosts' => $latestPosts,
        'latestNews'  => $latestNews,
    ]);
}
    // La méthode Lastnews() a été supprimée car elle est redondante.
}