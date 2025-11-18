<?php

namespace App\Http\Controllers;

use App\Models\CategorieFaq;
use Illuminate\Http\Request;

class CategorieFaqController extends Controller
{
    public function index()
    {
        $categories = CategorieFaq::all();
        return view('dashboard.categorie_faq', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'slug' => 'required|max:100|unique:categorie_faq,slug'
        ]);
        CategorieFaq::create($request->only(['name', 'slug']));
        return redirect()->route('dashboard.categorie_faq.index')->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, CategorieFaq $categorie_faq)
    {
        $request->validate([
            'name' => 'required|max:100',
            'slug' => 'required|max:100|unique:categorie_faq,slug,' . $categorie_faq->id
        ]);
        $categorie_faq->update($request->only(['name', 'slug']));
        return redirect()->route('dashboard.categorie_faq.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy(CategorieFaq $categorie_faq)
    {
        $categorie_faq->delete();
        return redirect()->route('dashboard.categorie_faq.index')->with('success', 'Catégorie supprimée.');
    }
}
