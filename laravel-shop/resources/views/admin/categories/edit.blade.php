@extends('layouts.admin')
@section('title', 'Modifier Catégorie')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Modifier : {{ $categorie->libelle }}</h5>
</div>
<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width:600px">
    <form action="{{ route('admin.categories.update', $categorie) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Libellé</label>
            <input type="text" name="libelle" class="form-control" value="{{ old('libelle', $categorie->libelle) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $categorie->description) }}</textarea>
        </div>
        <div class="mb-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="actif" id="actif" {{ $categorie->actif ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="actif">Active</label>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Image</label>
            @if($categorie->image)
                <div class="mb-2"><img src="{{ asset('storage/' . $categorie->image) }}" style="height:60px" class="rounded-2 border"></div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-google px-4">Enregistrer</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
