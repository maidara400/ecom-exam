@extends('layouts.app')
@section('title', 'Mes Commandes')
@section('content')
<div class="container">
    <h2 class="fw-bold mb-4"><i class="bi bi-bag me-2"></i>Mes Commandes</h2>

    @if($commandes->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <div style="font-size:3rem">📦</div>
            <h5 class="mt-3">Aucune commande</h5>
            <a href="{{ route('catalogue.index') }}" class="btn btn-google mt-3 mx-auto px-5">Parcourir le catalogue</a>
        </div>
    @else
        @foreach($commandes as $cmd)
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <span class="fw-bold font-monospace">{{ $cmd->reference }}</span>
                    <span class="text-muted small ms-2">{{ $cmd->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php
                        $colors = ['en_attente'=>'warning','payee'=>'info','en_traitement'=>'primary','expediee'=>'secondary','livree'=>'success','annulee'=>'danger'];
                    @endphp
                    <span class="badge bg-{{ $colors[$cmd->statut] ?? 'secondary' }}">{{ ucfirst(str_replace('_',' ',$cmd->statut)) }}</span>
                    <span class="fw-bold" style="color:#4285f4">{{ number_format($cmd->total_ttc, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
            <div class="row g-2">
                @foreach($cmd->lignes->take(3) as $ligne)
                <div class="col-auto">
                    <span class="badge bg-light text-dark border">🎴 {{ $ligne->produit->libelle }} x{{ $ligne->quantite }}</span>
                </div>
                @endforeach
                @if($cmd->lignes->count() > 3)
                    <div class="col-auto"><span class="badge bg-light text-muted">+{{ $cmd->lignes->count() - 3 }} autres</span></div>
                @endif
            </div>
            <div class="mt-3">
                <a href="{{ route('commandes.show', $cmd) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-eye me-1"></i>Voir le détail
                </a>
            </div>
        </div>
        @endforeach
        {{ $commandes->links() }}
    @endif
</div>
@endsection
