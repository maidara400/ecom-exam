<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $query = Commande::with(['user', 'vente'])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $commandes = $query->paginate(20)->withQueryString();
        return view('admin.commandes.index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        $commande->load(['user', 'lignes.produit', 'adresse', 'vente']);
        return view('admin.commandes.show', compact('commande'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        $request->validate(['statut' => 'required|in:en_attente,payee,en_traitement,expediee,livree,annulee']);
        $commande->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut de la commande mis à jour.');
    }
}
