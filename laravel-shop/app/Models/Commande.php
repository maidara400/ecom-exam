<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = ['user_id', 'adresse_id', 'statut', 'mode_paiement', 'total_ttc', 'reference'];

    public function user() { return $this->belongsTo(User::class); }
    public function adresse() { return $this->belongsTo(Adresse::class); }
    public function lignes() { return $this->hasMany(LigneCommande::class); }
    public function vente() { return $this->hasOne(Vente::class); }

    public static function genererReference(): string {
        return 'GCS-' . strtoupper(uniqid());
    }
}
