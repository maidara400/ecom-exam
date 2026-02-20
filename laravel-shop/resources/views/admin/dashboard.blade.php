@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Clients</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Produits</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_produits'] }}</h3>
                </div>
                <div class="stat-icon" style="background:#e8f5e9;color:#34a853">
                    <i class="bi bi-gift"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Commandes</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total_commandes'] }}</h3>
                </div>
                <div class="stat-icon" style="background:#fff3e0;color:#fbbc04">
                    <i class="bi bi-bag"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Chiffre d'affaires</p>
                    <h3 class="fw-bold mb-0" style="font-size:1.3rem">{{ number_format($stats['chiffre_affaires'], 0, ',', ' ') }}<small class="fs-6 fw-normal text-muted ms-1">FCFA</small></h3>
                </div>
                <div class="stat-icon" style="background:#fce8e6;color:#ea4335">
                    <i class="bi bi-currency-exchange"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Commandes récentes</h6>
                <a href="{{ route('admin.commandes.index') }}" class="btn btn-outline-primary btn-sm">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Référence</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['commandes_recentes'] as $cmd)
                        <tr>
                            <td><code class="small">{{ $cmd->reference }}</code></td>
                            <td>{{ $cmd->user->nom_complet }}</td>
                            <td class="fw-semibold" style="color:#4285f4">{{ number_format($cmd->total_ttc, 0, ',', ' ') }} FCFA</td>
                            <td>
                                @php $colors = ['en_attente'=>'warning','payee'=>'info','en_traitement'=>'primary','expediee'=>'secondary','livree'=>'success','annulee'=>'danger']; @endphp
                                <span class="badge bg-{{ $colors[$cmd->statut] ?? 'secondary' }}">{{ ucfirst(str_replace('_',' ',$cmd->statut)) }}</span>
                            </td>
                            <td><a href="{{ route('admin.commandes.show', $cmd) }}" class="btn btn-sm btn-outline-secondary py-0"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucune commande</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="table-card">
            <h6 class="fw-bold mb-3">⚠️ Stock faible</h6>
            @forelse($stats['produits_faible_stock'] as $p)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                    <div class="fw-semibold small">{{ $p->libelle }}</div>
                    <small class="text-muted">{{ $p->categorie->libelle }}</small>
                </div>
                <span class="badge bg-danger-subtle text-danger">{{ $p->stock }} restant(s)</span>
            </div>
            @empty
            <p class="text-muted text-center py-3 small">Aucun produit en stock faible 🎉</p>
            @endforelse
            <a href="{{ route('admin.produits.index') }}" class="btn btn-outline-secondary btn-sm mt-3 w-100">Gérer les produits</a>
        </div>
    </div>
</div>
@endsection
