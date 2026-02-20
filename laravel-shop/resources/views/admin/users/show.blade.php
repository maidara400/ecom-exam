@extends('layouts.admin')
@section('title', 'Profil Utilisateur')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">{{ $user->nom_complet }}</h5>
    <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-info' }}">{{ ucfirst($user->role) }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="table-card text-center">
            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold fs-1 mx-auto mb-3" style="width:80px;height:80px">
                {{ strtoupper(substr($user->prenom, 0, 1)) }}
            </div>
            <h5 class="fw-bold">{{ $user->nom_complet }}</h5>
            <p class="text-muted small mb-1">{{ $user->email }}</p>
            <p class="text-muted small mb-2">{{ $user->telephone ?? 'Pas de téléphone' }}</p>
            <span class="badge {{ $user->actif ? 'bg-success' : 'bg-secondary' }}">{{ $user->actif ? 'Compte actif' : 'Compte inactif' }}</span>
            <p class="text-muted small mt-2 mb-0">Inscrit le {{ $user->created_at->format('d/m/Y') }}</p>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Historique des commandes ({{ $user->commandes->count() }})</h6>
                <span class="badge bg-success-subtle text-success">{{ number_format($user->commandes->where('statut','!=','annulee')->sum('total_ttc'), 0, ',', ' ') }} FCFA</span>
            </div>
            @forelse($user->commandes as $cmd)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                    <code class="small">{{ $cmd->reference }}</code>
                    <span class="text-muted small ms-2">{{ $cmd->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php $colors = ['en_attente'=>'warning','payee'=>'info','en_traitement'=>'primary','expediee'=>'secondary','livree'=>'success','annulee'=>'danger']; @endphp
                    <span class="badge bg-{{ $colors[$cmd->statut] ?? 'secondary' }} small">{{ ucfirst(str_replace('_',' ',$cmd->statut)) }}</span>
                    <span class="fw-semibold small">{{ number_format($cmd->total_ttc, 0, ',', ' ') }} FCFA</span>
                    <a href="{{ route('admin.commandes.show', $cmd) }}" class="btn btn-sm btn-outline-secondary py-0"><i class="bi bi-eye"></i></a>
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-3">Aucune commande</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
