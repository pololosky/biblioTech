<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// les autres requests
use App\Http\Requests\LivreRequest;

// les models
use App\Models\Categorie;
use App\Models\Livre;

use Illuminate\Support\Facades\Storage; // pour tout ce qui est stockage

class LivresController extends Controller
{
    // public function index(){
    //     $categories = Categorie::all();
    //     $categoriesWithLivres = Categorie::has('livres')->get();
    //     $livres = Livre::with('categorie')->get();
    //     return view('livresPage',[
    //         'categories' => $categories,
    //         'categoriesWithLivres' => $categoriesWithLivres,
    //         'livres' => $livres,
    //     ]);
    // }

    public function index(Request $request){
        // Récupération des paramètres
        $search = $request->get('search');
        $categoryId = $request->get('category_id');
        $sort = $request->get('sort');

        // Commencer la requête Eloquent
        $livresQuery = Livre::query();
        
        // 1. Appliquer le filtre par catégorie
        if ($categoryId) {
            // Ajustez ceci selon votre structure de BDD (One-to-Many ou Many-to-Many)
            $livresQuery->where('category_id', $categoryId); 
        }

        // 2. Appliquer la recherche (live search)
        if ($search) {
            $livresQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                      ->orWhere('author', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        // 3. Appliquer le tri
        if ($sort) {
             $livresQuery->orderBy($sort, $sort === 'year' ? 'desc' : 'asc');
        }


        // Exécuter la requête
        $livres = $livresQuery->get(); 
        
        // 4. Déterminer le type de réponse
        
        // C'est la partie clé : vérifier si c'est une requête AJAX
        // Le JS envoie 'X-Requested-With' ou vous pouvez vérifier le paramètre 'is_ajax' que j'ai ajouté.
        if ($request->ajax() || $request->has('is_ajax')) {
            // Si c'est AJAX, renvoyer uniquement le HTML des cartes (le partiel)
            return view('partials.livre-cards', ['livres' => $livres])->render();
        }

        // Si ce n'est PAS AJAX, renvoyer la vue complète
        $categoriesWithLivres = Categorie::has('livres')->get();

        return view('livresPage', [ 
            'livres' => $livres,
            'categoriesWithLivres' => $categoriesWithLivres,
            'title' => 'Notre bibliothèque'
        ]);
    }

    // page vers la creation de livres
    public function create(){
        $categories = Categorie::all();
        $livre = new Livre;
        $livre->category_id = null; // ou une valeur par défaut
        return view('createLivre',[
            'categories' => $categories,
            'livre' => $livre,
        ]);
    }

    // la function pour creer un livres
    public function store(LivreRequest $request){  
        $data = $request->validated();

        // Gestion du fichier PDF
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('books', $fileName, 'public');
        
            $data['file_path'] = $filePath; // Stocke le chemin relatif
        }   
        
        // puis on cree le livre
        $livre = Livre::create($data);
        return redirect()->route('AdminDashboard')->with('success', 'Livre ajouté avec succès!');
    }

    public function edit($id){
        $livre = Livre::findOrFail($id);
        $categories = Categorie::all();
        return view('createLivre',[
            'categories' => $categories,
            'livre' => $livre,
        ]);
    }
    
    // 
    public function delete($id){
        $livre = Livre::findOrFail($id);
        Storage::disk('public')->delete($livre->file_path);
        $livre->delete();
        return redirect()->route('AdminDashboard')->with('success', 'Livre supprimé avec succès!');
    }

    // fonction pour la gestion des favoris et des saves
    /**
     * Ajoute ou retire le livre des favoris de l'utilisateur connecté.
     */
    public function toggleFavorite(Livre $livre)
    {
        // Utilise la méthode toggle() d'Eloquent pour ajouter/retirer l'enregistrement
        auth()->user()->favorites()->toggle($livre->id);

        $isNowFavorited = auth()->user()->favorites()->where('livre_id', $livre->id)->exists();
        
        // Redirection avec un message flash
        $message = $isNowFavorited 
                 ? "Le livre '{$livre->title}' a été ajouté à vos favoris."
                 : "Le livre '{$livre->title}' a été retiré de vos favoris.";

        return back()->with('success', $message);
    }

    /**
     * Ajoute ou retire le livre de la liste de lecture de l'utilisateur connecté.
     */
    public function toggleSaveBook(Livre $livre)
    {
        auth()->user()->saveBooks()->toggle($livre->id);

        $isNowInList = auth()->user()->saveBooks()->where('livre_id', $livre->id)->exists();
        
        $message = $isNowInList
                 ? "Le livre '{$livre->title}' a été ajouté à votre liste de lecture."
                 : "Le livre '{$livre->title}' a été retiré de votre liste de lecture.";

        return back()->with('success', $message);
    }

    /**
     * Affiche la vue qui contient l'iframe pour la lecture.
     */
    public function read(Livre $livre)
    {
        // Optionnel : Vérifiez ici si l'utilisateur a le droit de lire ce livre (payant, abonnement, etc.)
        // $this->authorize('read', $livre); 
        return view('read', compact('livre'));
    }

    // public function showPdfFile(Livre $livre)
    // {
    //     $filePath = $livre->file_path; // Ex: books/mon_livre.pdf
        
    //     // Chemin physique absolu que Laravel essaie d'atteindre
    //     $absolutePath = Storage::path($filePath); 
        
    //     // Vérifie si le fichier existe réellement à cet emplacement
    //     $exists = file_exists($absolutePath);
    
    //     return response()->json([
    //         'message' => 'Débogage du chemin du PDF',
    //         'file_path_from_db' => $filePath,
    //         'expected_absolute_path' => $absolutePath,
    //         'file_exists_on_disk' => $exists,
    //     ]);
    // }

    public function showPdfFile(Livre $livre)
    {
        // Le chemin stocké est 'books/nom_du_fichier.pdf'
        $filePath = $livre->file_path; 
        
        // --- Correction : Utilisation explicite du disque 'public' ---
        $disk = 'public';

        // 1. Vérification de l'existence sur le disque 'public' (storage/app/public/)
        if (!Storage::disk($disk)->exists($filePath)) {
            \Log::error("Fichier PDF non trouvé pour le livre ID: {$livre->id} sur le disque '{$disk}' au chemin: {$filePath}");
            abort(404, "Le document n'a pas pu être trouvé.");
        }
        
        // 2. Obtient le chemin physique absolu à partir du disque 'public'
        $absolutePath = Storage::disk($disk)->path($filePath);
        
        // 3. Servir le Fichier
        // 'response()->file()' fonctionne très bien avec le chemin absolu
        return response()->file(
            $absolutePath, 
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"' 
            ]
        );
    }
}