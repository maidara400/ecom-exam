<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::with('categorie')->latest()->paginate(15);
        return view('admin.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::where('actif', true)->get();
        return view('admin.produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle'      => 'required|string|max:200',
            'description'  => 'nullable|string',
            'prix'         => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'actif'        => 'boolean',
            'image'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $data['actif'] = $request->boolean('actif');
        Produit::create($data);

        return redirect()->route('admin.produits.index')->with('success', 'Produit créé.');
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::where('actif', true)->get();
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'libelle'      => 'required|string|max:200',
            'description'  => 'nullable|string',
            'prix'         => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'image'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $data['actif'] = $request->boolean('actif');
        $produit->update($data);

        return redirect()->route('admin.produits.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return back()->with('success', 'Produit supprimé.');
    }

    public function toggleActif(Produit $produit)
    {
        $produit->update(['actif' => !$produit->actif]);
        return back()->with('success', 'Statut modifié.');
    }
}
