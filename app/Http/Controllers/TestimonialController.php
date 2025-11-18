<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderByDesc('submitted_at')->get();
        return view('dashboard.testimonials', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|max:100',
            'student_photo' => 'nullable|image|max:2048',
            'title' => 'nullable|max:150',
            'content' => 'required',
            'orientation_field' => 'nullable|max:150',
            'level' => 'nullable|max:100',
            'published' => 'boolean'
        ]);

        if ($request->hasFile('student_photo')) {
            $validated['student_photo'] = $request->file('student_photo')->store('testimonials', 'public');
        }

        Testimonial::create($validated);

        return redirect()->route('dashboard.testimonials')->with('success', 'Témoignage ajouté.');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'student_name' => 'required|max:100',
            'student_photo' => 'nullable|image|max:2048',
            'title' => 'nullable|max:150',
            'content' => 'required',
            'orientation_field' => 'nullable|max:150',
            'level' => 'nullable|max:100',
            'published' => 'boolean'
        ]);

        if ($request->hasFile('student_photo')) {
            $validated['student_photo'] = $request->file('student_photo')->store('testimonials', 'public');
        }

        $testimonial->update($validated);

        return redirect()->route('dashboard.testimonials')->with('success', 'Témoignage modifié.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('dashboard.testimonials')->with('success', 'Témoignage supprimé.');
    }
    public function publicIndex()

    {
        // 1. Récupérer uniquement les témoignages marqués comme "publiés".
        // 2. Les trier par date de soumission, les plus récents en premier.
        $testimonials = Testimonial::where('published', true)
                                   ->orderByDesc('submitted_at')
                                   ->get();

        // 3. Envoyer les données à la vue 'testimonials.blade.php'.
        return view('testimonials', compact('testimonials'));
    }
}
