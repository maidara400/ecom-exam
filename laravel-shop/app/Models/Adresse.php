<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adresse extends Model
{
    protected $fillable = ['user_id', 'pays', 'ville', 'adresse_ligne', 'code_postal', 'par_defaut'];
    protected $casts = ['par_defaut' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function commandes() { return $this->hasMany(Commande::class); }
}
