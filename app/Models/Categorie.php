<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// les models
use App\Models\Livre;

class Categorie extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function livres()
    {
        return $this->hasMany(Livre::class,'category_id');
    }
}