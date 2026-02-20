<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'     => User::where('role', 'client')->count(),
            'total_produits'  => Produit::count(),
            'total_commandes' => Commande::count(),
            'chiffre_affaires'=> Commande::where('statut', '!=', 'annulee')->sum('total_ttc'),
            'commandes_recentes' => Commande::with('user')->latest()->take(5)->get(),
            'produits_faible_stock' => Produit::where('stock', '<=', 5)->where('actif', true)->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
