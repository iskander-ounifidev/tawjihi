<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsCategoryController extends Controller
{
    public function index()
    {
        $newsCategories = NewsCategory::all();
        return view('dashboard.news_categories', compact('newsCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'slug' => 'required|max:100|unique:news_categories,slug'
        ]);
        NewsCategory::create($request->only(['name', 'slug']));
        // Correction : rediriger vers la route dashboard.news_categories.index
        return redirect()->route('dashboard.news_categories.index')->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, NewsCategory $news_category)
    {
        $request->validate([
            'name' => 'required|max:100',
            'slug' => 'required|max:100|unique:news_categories,slug,' . $news_category->id
        ]);
        $news_category->update($request->only(['name', 'slug']));
        // Correction : rediriger vers la route dashboard.news_categories.index
        return redirect()->route('dashboard.news_categories.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy($id)
    {
        $category = \App\Models\NewsCategory::findOrFail($id);
        $category->delete();
        // Correction : rediriger vers la route dashboard.news_categories.index
        return redirect()->route('dashboard.news_categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}
