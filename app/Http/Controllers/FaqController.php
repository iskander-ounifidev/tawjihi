<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\CategorieFaq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = \App\Models\Faq::with('categorie')->get();
        $categories = CategorieFaq::all();
        return view('dashboard.faq', compact('faqs', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'categorie_faq_id' => 'nullable|exists:categorie_faq,id'
        ]);
        \App\Models\Faq::create($request->only(['question', 'answer', 'categorie_faq_id']));
        return redirect()->route('dashboard.faq.index')->with('success', 'FAQ ajoutée avec succès.');
    }

    public function update(Request $request, \App\Models\Faq $faq)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'categorie_faq_id' => 'nullable|exists:categorie_faq,id'
        ]);
        $faq->update($request->only(['question', 'answer', 'categorie_faq_id']));
        return redirect()->route('dashboard.faq.index')->with('success', 'FAQ modifiée avec succès.');
    }

    public function destroy(\App\Models\Faq $faq)
    {
        $faq->delete();
        // Correction : rediriger vers la route dashboard.faq.index
        return redirect()->route('dashboard.faq.index')
            ->with('success', 'FAQ supprimée avec succès.');
    }

    public function publicIndex()
    {
        // 1. Récupérer toutes les catégories pour les boutons de filtre.
        $categories = CategorieFaq::all();

        // 2. Récupérer toutes les FAQ avec leur catégorie associée (eager loading).
        //    On les trie par ordre pour un affichage cohérent.
        $faqs = Faq::with('categorie')->orderBy('question')->get();

        // 3. Envoyer les données à la vue 'faq.blade.php'.
        return view('faq', compact('faqs', 'categories'));
    }
}
