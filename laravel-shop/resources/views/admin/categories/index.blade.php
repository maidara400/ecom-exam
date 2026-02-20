@extends('layouts.admin')
@section('title', 'Catégories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">🏷️ Catégories</h5>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-google"><i class="bi bi-plus-lg me-2"></i>Nouvelle catégorie</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Libellé</th><th>Slug</th><th>Produits</th><th>Statut</th><th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="text-muted small">{{ $cat->id }}</td>
                    <td>
                        <div class="fw-semibold">{{ $cat->libelle }}</div>
                        <small class="text-muted">{{ Str::limit($cat->description, 50) }}</small>
                    </td>
                    <td><code class="small">{{ $cat->slug }}</code></td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $cat->produits_count }} produit(s)</span></td>
                    <td><span class="badge {{ $cat->actif ? 'bg-success' : 'bg-secondary' }}">{{ $cat->actif ? 'Actif' : 'Inactif' }}</span></td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucune catégorie. <a href="{{ route('admin.categories.create') }}">En créer une</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection
