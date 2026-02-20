<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['nom', 'prenom', 'email', 'telephone', 'role', 'password', 'actif'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'actif' => 'boolean'];

    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function adresses() { return $this->hasMany(Adresse::class); }

    public function panier() { return $this->hasOne(Panier::class); }

    public function commandes() { return $this->hasMany(Commande::class); }

    public function adresseParDefaut() {
        return $this->adresses()->where('par_defaut', true)->first();
    }

    public function getNomCompletAttribute(): string {
        return $this->prenom . ' ' . $this->nom;
    }
}
