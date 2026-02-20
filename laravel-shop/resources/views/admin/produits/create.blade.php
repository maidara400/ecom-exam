@extends('layouts.admin')
@section('title', 'Nouveau Produit')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Ajouter un produit</h5>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width:700px">
    <form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Libellé <span class="text-danger">*</span></label>
                <input type="text" name="libelle" class="form-control @error('libelle') is-invalid @enderror"
                       value="{{ old('libelle') }}" required>
                @error('libelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Prix (FCFA) <span class="text-danger">*</span></label>
                <input type="number" name="prix" class="form-control @error('prix') is-invalid @enderror"
                       value="{{ old('prix') }}" min="0" step="50" required>
                @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                       value="{{ old('stock', 0) }}" min="0" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
                <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror" required>
                    <option value="">-- Choisir --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>{{ $cat->libelle }}</option>
                    @endforeach
                </select>
                @error('categorie_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="actif" id="actif" {{ old('actif', true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="actif">Actif</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button class="btn btn-google px-4"><i class="bi bi-check-lg me-2"></i>Créer le produit</button>
                <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </div>
    </form>
</div>
@endsection
