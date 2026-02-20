@extends('layouts.app')
@section('title', 'Commande ' . $commande->reference)
@section('content')
<div class="container" style="max-width:800px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('commandes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h4 class="fw-bold mb-0">Commande {{ $commande->reference }}</h4>
    </div>

    @php $colors = ['en_attente'=>'warning','payee'=>'info','en_traitement'=>'primary','expediee'=>'secondary','livree'=>'success','annulee'=>'danger']; @endphp
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Statut</small>
                <span class="badge bg-{{ $colors[$commande->statut] ?? 'secondary' }} fs-6 mt-1">{{ ucfirst(str_replace('_',' ',$commande->statut)) }}</span>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Date</small>
                <span class="fw-semibold">{{ $commande->created_at->format('d/m/Y') }}</span>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Paiement</small>
                <span class="fw-semibold">{{ str_replace('_',' ', $commande->mode_paiement) }}</span>
            </div>
            <div class="col-md-3 text-center">
                <small class="text-muted d-block">Total</small>
                <span class="fw-bold fs-5" style="color:#4285f4">{{ number_format($commande->total_ttc, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h6 class="fw-bold mb-3">Articles</h6>
        @foreach($commande->lignes as $ligne)
        <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:55px;height:55px;font-size:1.8rem">🎴</div>
            <div class="flex-grow-1">
                <div class="fw-semibold">{{ $ligne->produit->libelle }}</div>
                <small class="text-muted">x{{ $ligne->quantite }} × {{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</small>
            </div>
            <div class="fw-bold">{{ number_format($ligne->somme_total, 0, ',', ' ') }} FCFA</div>
        </div>
        @endforeach
        <div class="d-flex justify-content-end mt-3 pt-3 border-top">
            <span class="fw-bold fs-5">Total : <span style="color:#4285f4">{{ number_format($commande->total_ttc, 0, ',', ' ') }} FCFA</span></span>
        </div>
    </div>
</div>
@endsection
