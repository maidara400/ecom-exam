<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Panier;
use App\Models\Vente;
use App\Models\Adresse;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function checkout()
    {
        $panier = Panier::where('user_id', auth()->id())->with('panierProduits.produit')->first();

        if (!$panier || $panier->panierProduits->isEmpty()) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }

        $adresses = auth()->user()->adresses;
        return view('commandes.checkout', compact('panier', 'adresses'));
    }

    public function passer(Request $request)
    {
        $request->validate([
            'mode_paiement' => 'required|in:carte,mobile_money,virement',
            'adresse_id'    => 'nullable|exists:adresses,id',
        ]);

        $panier = Panier::where('user_id', auth()->id())->with('panierProduits.produit')->first();

        if (!$panier || $panier->panierProduits->isEmpty()) {
            return redirect()->route('panier.index')->with('error', 'Panier vide.');
        }

        $total = $panier->total();

        $commande = Commande::create([
            'user_id'       => auth()->id(),
            'adresse_id'    => $request->adresse_id,
            'statut'        => 'payee',
            'mode_paiement' => $request->mode_paiement,
            'total_ttc'     => $total,
            'reference'     => Commande::genererReference(),
        ]);

        foreach ($panier->panierProduits as $pp) {
            LigneCommande::create([
                'commande_id'   => $commande->id,
                'produit_id'    => $pp->produit_id,
                'quantite'      => $pp->quantite,
                'prix_unitaire' => $pp->produit->prix,
                'remise'        => 0,
                'somme_total'   => $pp->produit->prix * $pp->quantite,
            ]);
            $pp->produit->decrement('stock', $pp->quantite);
        }

        Vente::create([
            'commande_id' => $commande->id,
            'statut'      => 'completee',
        ]);

        $panier->panierProduits()->delete();
        $panier->update(['statut' => 'converti']);

        return redirect()->route('commandes.confirmation', $commande)->with('success', 'Commande passée avec succès !');
    }

    public function index()
    {
        $commandes = Commande::where('user_id', auth()->id())
            ->with(['lignes.produit', 'vente'])
            ->latest()
            ->paginate(10);
        return view('commandes.index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        abort_if($commande->user_id !== auth()->id(), 403);
        $commande->load(['lignes.produit', 'adresse', 'vente']);
        return view('commandes.show', compact('commande'));
    }

    public function confirmation(Commande $commande)
    {
        abort_if($commande->user_id !== auth()->id(), 403);
        $commande->load(['lignes.produit', 'vente']);
        return view('commandes.confirmation', compact('commande'));
    }
}
