<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::orderByDesc('submitted_at')->get();
        return view('dashboard.contacts', compact('contacts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|max:150',
            'message' => 'required',
        ]);
        Contact::create($request->only(['name', 'email', 'subject', 'message']));
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('contact')->with('success', 'Message envoyé avec succès.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('dashboard.contacts')->with('success', 'Message supprimé.');
    }
}
