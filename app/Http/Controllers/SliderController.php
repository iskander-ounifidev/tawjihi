<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        return view('dashboard.slide', compact('sliders'));
    }

    public function create()
    {
        return view('sliders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:150',
            'description' => 'required',
            'image' => 'required|max:255',
            'link' => 'nullable|max:255',
            'active' => 'boolean'
        ]);
        Slider::create($validated);
        // Redirigez vers la route dashboard.slide.index (admin)
        return redirect()->route('dashboard.slide.index')->with('success', 'Slider ajouté avec succès.');
    }

    public function edit(Slider $slider)
    {
        return view('sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'title' => 'required|max:150',
            'description' => 'required',
            'image' => 'required|max:255',
            'link' => 'nullable|max:255',
            'active' => 'boolean'
        ]);
        $slider->update($validated);
        // Redirigez vers la route dashboard.slide.index (admin)
        return redirect()->route('dashboard.slide.index')->with('success', 'Slider modifié avec succès.');
    }

    public function destroy(Slider $slider)
    {
        $slider->delete();
        // Rediriger vers la route dashboard.slide.index (admin), pas sliders.index (public)
        return redirect()->route('dashboard.slide.index')->with('success', 'Slider supprimé avec succès.');
    }
}
