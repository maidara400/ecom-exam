<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panier extends Model
{
    protected $fillable = ['user_id', 'statut'];

    public function user() { return $this->belongsTo(User::class); }

    public function panierProduits() { return $this->hasMany(PanierProduit::class); }

    public function produits() { return $this->belongsToMany(Produit::class, 'panier_produits')->withPivot('quantite')->withTimestamps(); }

    public function total(): float {
        return $this->panierProduits->sum(fn($pp) => $pp->produit->prix * $pp->quantite);
    }

    public function nombreArticles(): int {
        return $this->panierProduits->sum('quantite');
    }
}
