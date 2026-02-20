<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['libelle', 'description', 'image', 'slug', 'actif'];
    protected $casts = ['actif' => 'boolean'];

    public function produits() { return $this->hasMany(Produit::class); }
}
