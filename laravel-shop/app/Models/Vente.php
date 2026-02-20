<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $fillable = ['commande_id', 'statut', 'date_vente'];

    public function commande() { return $this->belongsTo(Commande::class); }
    public function lignes() { return $this->commande->lignes(); }
}
