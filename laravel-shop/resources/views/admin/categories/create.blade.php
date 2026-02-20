@extends('layouts.admin')
@section('title', 'Nouvelle Catégorie')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Ajouter une catégorie</h5>
</div>
<div class="card border-0 shadow-sm rounded-4 p-4" style="max-width:600px">
    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Libellé</label>
            <input type="text" name="libelle" class="form-control" value="{{ old('libelle') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-google px-4">Créer</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
