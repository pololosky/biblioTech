<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// les models
use App\Models\Categorie;
use App\Models\Livre;


class AdminController extends Controller
{
    public function index(){
        $categories = Categorie::all();
        $livres = Livre::all();
        $categoriesWithLivres = Categorie::has('livres')->get();
        return view('AdminDashboard',[
            'categories' => $categories,
            'livres' => $livres,
            'categoriesWithLivres' => $categoriesWithLivres,
        ]);
    }
}