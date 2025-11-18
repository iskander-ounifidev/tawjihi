<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Affiche la liste des catégories sur la page principale.
     */
    public function index()
    {
        // 'latest()' est un raccourci lisible pour orderBy('created_at', 'desc')
        $categories = Category::latest()->get();
        return view('dashboard.categories', compact('categories'));
    }

    /**
     * Enregistre une nouvelle catégorie envoyée via la modale.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:categories,slug'
        ]);

        Category::create($validated);

        return redirect()->route('dashboard.categories.index')
                         ->with('success', 'Catégorie ajoutée avec succès.');
    }

    /**
     * Met à jour une catégorie existante via la modale.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            // Assure que le slug est unique, sauf pour l'enregistrement actuel.
            'slug' => 'required|string|max:100|unique:categories,slug,' . $category->id
        ]);

        $category->update($validated);

        return redirect()->route('dashboard.categories.index')
                         ->with('success', 'Catégorie modifiée avec succès.');
    }

    /**
     * Supprime une catégorie.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('dashboard.categories.index')
                         ->with('success', 'Catégorie supprimée avec succès.');
    }
}