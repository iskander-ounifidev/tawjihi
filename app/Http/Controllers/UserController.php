<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Peut être retiré si on se fie au cast du modèle
use Illuminate\Support\Facades\Password;
// Inutile d'importer Str si non utilisé
// use Illuminate\Support\Str;

// Il est plus propre d'utiliser l'alias 'Controller' que le FQCN
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function __construct()
    {
        // CORRECTION MAJEURE : Le middleware 'auth' ne doit pas s'appliquer
        // à la connexion, ni à la réinitialisation du mot de passe.
        // Un utilisateur non connecté doit pouvoir accéder à ces fonctionnalités.
        $this->middleware('auth')->except([
            'login',
            'forgotPassword',
            'resetPassword'
        ]);
    }

    // Afficher tous les utilisateurs
    public function index()
    {
        // Votre logique pour la réponse JSON est bonne.
        if (request()->expectsJson()) {
            $users = User::orderByDesc('id')->get();
            return response()->json($users); // Pas besoin de ->values() ou d'options spéciales ici.
        }
        $users = User::orderByDesc('id')->get();
        return view('dashboard.users', compact('users'));
    }

    // Créer un nouvel utilisateur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8', // Bonne pratique : ajouter une longueur minimale
            'role' => 'sometimes|in:admin,editor,visitor' // 'sometimes' est plus adapté que 'in' seul
        ]);

        // AMÉLIORATION : Pas besoin de hacher manuellement le mot de passe.
        // Le cast 'hashed' dans le modèle User s'en occupe automatiquement.
        // unset($validated['password']); // On pourrait le faire, mais create() va le gérer
        // $validated['password'] = Hash::make($validated['password']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Laravel hache cette valeur grâce au cast
            'role' => $validated['role'] ?? 'visitor',
        ]);

        return response()->json($user, 201);
    }

    // Afficher un utilisateur
    public function show($id)
    {
        return response()->json(User::findOrFail($id));
    }

    // Mettre à jour un utilisateur
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8', // 'sometimes' pour la mise à jour
            'role' => 'sometimes|in:admin,editor,visitor'
        ]);

        // AMÉLIORATION : Si un mot de passe est fourni, le cast du modèle le hachera.
        // La logique `if (isset...` n'est plus nécessaire.
        // Si 'password' n'est pas dans $validated, la méthode update() l'ignorera simplement.
        
        $user->update($validated);

        return response()->json($user);
    }

    // Supprimer un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        // 204 No Content est plus sémantique pour une suppression réussie sans corps de réponse.
        return response()->json(null, 204);
    }

    // Login utilisateur (API - Session)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Point important : ceci est une connexion basée sur les SESSIONS (stateful).
        // Ce n'est pas une connexion par token (stateless) pour une API pure (ex: mobile).
        // Pour une API pure, on utiliserait Laravel Sanctum pour générer un token.
        // L'implémentation actuelle est parfaite pour une SPA (Single Page Application) comme Vue/React.

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return response()->json(Auth::user()); // Retourner l'utilisateur est suffisant.
        }

        return response()->json(['message' => 'Les identifiants fournis sont incorrects.'], 401);
    }

    // Le code pour forgotPassword et resetPassword était déjà très bon.
    // Les corrections sont mineures et basées sur les standards.

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 422);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                // Le cast du modèle s'occupera du hachage, mais forcer ici est plus explicite et sûr.
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 422);
    }
}