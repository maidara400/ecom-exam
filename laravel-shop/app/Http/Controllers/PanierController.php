<?php

namespace App\Http\Controllers;

use App\Models\Panier;
use App\Models\PanierProduit;
use App\Models\Produit;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    private function getPanier(): Panier
    {
        return Panier::firstOrCreate(
            ['user_id' => auth()->id()],
            ['statut' => 'actif']
        );
    }

    public function index()
    {
        $panier = $this->getPanier();
        $panier->load('panierProduits.produit.categorie');
        return view('panier.index', compact('panier'));
    }

    public function ajouter(Request $request, Produit $produit)
    {
        $request->validate(['quantite' => 'integer|min:1|max:10']);
        $qte = $request->quantite ?? 1;

        if ($produit->stock < $qte) {
            return back()->with('error', 'Stock insuffisant pour ce produit.');
        }

        $panier = $this->getPanier();
        $ligne = PanierProduit::where('panier_id', $panier->id)
            ->where('produit_id', $produit->id)->first();

        if ($ligne) {
            $nouvelle = $ligne->quantite + $qte;
            if ($nouvelle > $produit->stock) {
                return back()->with('error', 'Stock insuffisant.');
            }
            $ligne->update(['quantite' => $nouvelle]);
        } else {
            PanierProduit::create([
                'panier_id'  => $panier->id,
                'produit_id' => $produit->id,
                'quantite'   => $qte,
            ]);
        }

        return redirect()->route('panier.index')->with('success', 'Produit ajouté au panier !');
    }

    public function supprimer(PanierProduit $ligne)
    {
        abort_if($ligne->panier->user_id !== auth()->id(), 403);
        $ligne->delete();
        return back()->with('success', 'Article supprimé du panier.');
    }

    public function modifierQte(Request $request, PanierProduit $ligne)
    {
        abort_if($ligne->panier->user_id !== auth()->id(), 403);
        $request->validate(['quantite' => 'required|integer|min:1']);
        $ligne->update(['quantite' => $request->quantite]);
        return back()->with('success', 'Quantité mise à jour.');
    }

    public function vider()
    {
        $panier = $this->getPanier();
        $panier->panierProduits()->delete();
        return back()->with('success', 'Panier vidé.');
    }
}
