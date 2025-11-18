<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::all();
        return view('dashboard.newsletter', compact('subscribers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletter_subscribers,email',
        ]);
        NewsletterSubscriber::create(['email' => $request->email]);
        return redirect()->route('dashboard.newsletter')->with('success', 'Abonné ajouté avec succès.');
    }

    public function destroy(NewsletterSubscriber $newsletter_subscriber)
    {
        $newsletter_subscriber->delete();
        return redirect()->route('dashboard.newsletter')->with('success', 'Abonné supprimé.');
    }
}
