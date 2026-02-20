<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = ['libelle', 'description', 'prix', 'image', 'stock', 'actif', 'categorie_id'];
    protected $casts = ['actif' => 'boolean', 'prix' => 'float'];

    public function categorie() { return $this->belongsTo(Categorie::class); }

    public function lignesCommande() { return $this->hasMany(LigneCommande::class); }

    public function panierProduits() { return $this->hasMany(PanierProduit::class); }

    public function enStock(): bool { return $this->stock > 0; }
}
