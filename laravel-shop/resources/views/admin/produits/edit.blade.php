@extends('layouts.admin')
@section('title', 'Modifier le Produit')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Modifier : {{ $produit->libelle }}</h5>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width:700px">
    <form action="{{ route('admin.produits.update', $produit) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Libellé</label>
                <input type="text" name="libelle" class="form-control" value="{{ old('libelle', $produit->libelle) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $produit->description) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Prix (FCFA)</label>
                <input type="number" name="prix" class="form-control" value="{{ old('prix', $produit->prix) }}" min="0" step="50" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $produit->stock) }}" min="0" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Catégorie</label>
                <select name="categorie_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $produit->categorie_id == $cat->id ? 'selected' : '' }}>{{ $cat->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="actif" id="actif" {{ $produit->actif ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="actif">Actif</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Image</label>
                @if($produit->image)
                    <div class="mb-2"><img src="{{ asset('storage/' . $produit->image) }}" style="height:80px" class="rounded-2 border"></div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button class="btn btn-google px-4"><i class="bi bi-check-lg me-2"></i>Enregistrer</button>
                <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </div>
    </form>
</div>
@endsection
