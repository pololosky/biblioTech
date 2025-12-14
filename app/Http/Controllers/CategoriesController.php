<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// les models
use App\Models\Categorie;

class CategoriesController extends Controller
{
    // public function index(){
    //     $categories =  Categorie::all();
    //     // on renvoie les categories a la vue categoriesPage
    //     return view('categoriesPage',['categories'=>$categories]);
    // }

        public function index(){
            $categories =  Categorie::all();
            // 1. Charger les catégories et compter le nombre de livres associés
            $popularCategories = Categorie::query()
                // Utiliser withCount pour compter les livres liés (cela crée le champ 'livres_count')
                ->withCount('livres') 
                
                // 2. Filtrer : N'afficher que les catégories qui ont au moins 1 livre (c.count > 0)
                ->has('livres') // Raccourci Eloquent équivalent à where('livres_count', '>', 0)
                
                // 3. Trier : Trier par le nombre de livres dans l'ordre décroissant (b.count - a.count)
                ->orderByDesc('livres_count')
                
                // 4. Limiter : Sélectionner les 4 premières (slice(0, 4))
                ->limit(4) 
                
                // Exécuter la requête
                ->get();
                
            // --- Autres logiques ici ---
            
            return view('categoriesPage', [
                // Passez la collection préparée à la vue
                'popularCategories' => $popularCategories,
                'categories' => $categories,
            ]);
        }
}