<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// les models
use App\Models\Categorie;

class homeController extends Controller
{
    // function pour afficher la page d'acceuil
    public function index(){
        // avec cette ligne ont recupere les 8 dernieres categories ajouter
        $categories = Categorie::latest()->take(8)->get();
        return view('homePage',[
            'categories' => $categories
        ]);
    }
}