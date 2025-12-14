<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// les autres models
use App\Models\Categorie;

class Livre extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'category_id',
        'image',
        'publication_date',
        'file_path',
        'pages',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Relation Many-to-Many inverse pour savoir qui a ce livre en favori
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites', 'livre_id', 'user_id');
    }

    // Relation Many-to-Many inverse pour savoir qui a ce livre dans sa liste
    public function inSaveBookOf()
    {
        return $this->belongsToMany(User::class, 'save_books', 'livre_id', 'user_id');
    }
    
    /* * Accesseurs pour faciliter l'affichage dans la vue Blade
     * Ces fonctions vérifient l'état du livre pour l'utilisateur connecté
     */
    
    public function getIsFavoritedAttribute()
    {
        if (!auth()->check()) {
            return false;
        }
        // Utilise la méthode contains() sur la relation pour vérifier l'existence
        return $this->favoritedBy()->where('user_id', auth()->id())->exists();
    }

    public function getIsInSaveBookAttribute()
    {
        if (!auth()->check()) {
            return false;
        }
        return $this->inSaveBookOf()->where('user_id', auth()->id())->exists();
    }
}