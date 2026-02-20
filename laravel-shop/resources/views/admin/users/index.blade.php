@extends('layouts.admin')
@section('title', 'Utilisateurs')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">👤 Utilisateurs</h5>
    <a href="{{ route('admin.users.create') }}" class="btn btn-google"><i class="bi bi-plus-lg me-2"></i>Nouvel utilisateur</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Commandes</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px">
                                {{ strtoupper(substr($u->prenom, 0, 1)) }}
                            </div>
                            <div><div class="fw-semibold">{{ $u->nom_complet }}</div><small class="text-muted">{{ $u->telephone }}</small></div>
                        </div>
                    </td>
                    <td class="small text-muted">{{ $u->email }}</td>
                    <td><span class="badge {{ $u->role === 'admin' ? 'bg-danger' : 'bg-info' }}">{{ ucfirst($u->role) }}</span></td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $u->commandes_count }}</span></td>
                    <td>
                        <form action="{{ route('admin.users.toggle', $u) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $u->actif ? 'btn-success' : 'btn-outline-secondary' }} py-0"
                                    {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                                {{ $u->actif ? '✓ Actif' : '✗ Inactif' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            @if($u->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucun utilisateur</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
