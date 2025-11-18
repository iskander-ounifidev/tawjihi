<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Importer la façade DB

class DashboardController extends Controller
{
    /**
     * Affiche la page principale du tableau de bord avec des statistiques.
     */
    public function index()
    {
        // Récupérer les statistiques avec des requêtes optimisées
        $stats = [
            'news_count' => News::count(),
            'categories_count' => NewsCategory::count(),
            'faq_count' => Faq::count(),
        ];

        // Récupérer les 5 dernières actualités ajoutées
        $latestNews = News::with('author')->latest()->take(5)->get();

        // Passer les données à la vue
        return view('dashboard.index', compact('stats', 'latestNews'));
    }
}