<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $categories = Categorie::where('actif', true)->get();
        $query = Produit::where('actif', true)->with('categorie');

        if ($request->filled('categorie')) {
            $query->where('categorie_id', $request->categorie);
        }
        if ($request->filled('q')) {
            $query->where('libelle', 'like', '%' . $request->q . '%');
        }

        $produits = $query->paginate(12)->withQueryString();

        return view('public.catalogue', compact('produits', 'categories'));
    }

    public function show(Produit $produit)
    {
        abort_if(!$produit->actif, 404);
        $similaires = Produit::where('categorie_id', $produit->categorie_id)
            ->where('id', '!=', $produit->id)
            ->where('actif', true)
            ->take(4)->get();

        return view('public.show', compact('produit', 'similaires'));
    }
}
