<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashController extends Controller
{
    public function index()
    {
        // Charger les favoris pour l'affichage initial
        $livres = auth()->user()->favorites()->get();
        
        // La vue a besoin des livres initiaux et du titre
        return view('dashboard', [
            'livres' => $livres,
            'current_title' => 'Mes Livres Favoris'
        ]);
    }

    /**
     * Récupère la liste des livres favoris pour AJAX.
     */
    public function getFavorites()
    {
        $livres = auth()->user()->favorites()->get();
        
        // Retourne le HTML partiel de la grille de livres
        return view('partials.dashboard-content', [
            'livres' => $livres
        ])->render();
    }

    public function getSaveBooks()
    {
        $livres = auth()->user()->saveBooks()->get();
        
        // Retourne le HTML partiel de la grille de livres
        return view('partials.dashboard-content', [
            'livres' => $livres
        ])->render();
    }
}