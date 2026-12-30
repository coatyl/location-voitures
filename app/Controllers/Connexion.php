<?php

namespace App\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Connexion
{
    // Le formulaire de connexion
    public function index()
    {
        return view('connexion');
    }

    // Compare l'email et le mot de passe avec la table users
    public function connecter(Request $request)
    {
        $donnees = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($donnees)) {
            return back()->withErrors('Email ou mot de passe incorrect.')->onlyInput('email');
        }

        // Nouvelle session, pour que personne ne réutilise l'ancienne
        $request->session()->regenerate();

        // Retourne à la page demandée, sinon à l'accueil
        return redirect()->intended('/');
    }

    // Ferme la session
    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();

        return redirect('/connexion');
    }
}
