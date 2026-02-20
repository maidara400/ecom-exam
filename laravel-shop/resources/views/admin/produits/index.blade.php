@extends('layouts.admin')
@section('title', 'Gestion des Produits')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">🎴 Produits</h5>
        <small class="text-muted">{{ $produits->total() }} produit(s) au total</small>
    </div>
    <a href="{{ route('admin.produits.create') }}" class="btn btn-google"><i class="bi bi-plus-lg me-2"></i>Nouveau produit</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produits as $p)
                <tr>
                    <td class="text-muted small">{{ $p->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-light rounded-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;font-size:1.3rem">🎴</div>
                            <div>
                                <div class="fw-semibold">{{ $p->libelle }}</div>
                                <small class="text-muted">{{ Str::limit($p->description, 40) }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $p->categorie->libelle }}</span></td>
                    <td class="fw-semibold" style="color:#4285f4">{{ number_format($p->prix, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @if($p->stock <= 5)
                            <span class="badge bg-danger-subtle text-danger">{{ $p->stock }}</span>
                        @else
                            <span class="text-success fw-semibold">{{ $p->stock }}</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.produits.toggle', $p) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $p->actif ? 'btn-success' : 'btn-outline-secondary' }} py-0">
                                {{ $p->actif ? '✓ Actif' : '✗ Inactif' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.produits.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.produits.destroy', $p) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Aucun produit. <a href="{{ route('admin.produits.create') }}">Créer le premier</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $produits->links() }}</div>
</div>
@endsection
