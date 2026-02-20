@extends('layouts.app')
@section('title', 'Commande confirmée')
@section('content')
<div class="container" style="max-width:700px">
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <div style="font-size:4rem">🎉</div>
        <h3 class="fw-bold mt-3 text-success">Commande confirmée !</h3>
        <p class="text-muted">Merci pour votre achat. Votre commande a été traitée avec succès.</p>

        <div class="bg-light rounded-3 p-4 my-4 text-start">
            <div class="row g-2">
                <div class="col-6">
                    <small class="text-muted">Référence</small>
                    <div class="fw-bold font-monospace">{{ $commande->reference }}</div>
                </div>
                <div class="col-6">
                    <small class="text-muted">Statut</small>
                    <div><span class="badge bg-success">Payée</span></div>
                </div>
                <div class="col-6">
                    <small class="text-muted">Mode de paiement</small>
                    <div class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $commande->mode_paiement) }}</div>
                </div>
                <div class="col-6">
                    <small class="text-muted">Total</small>
                    <div class="fw-bold fs-5" style="color:#4285f4">{{ number_format($commande->total_ttc, 0, ',', ' ') }} FCFA</div>
                </div>
            </div>
        </div>

        <h6 class="fw-bold mb-3 text-start">Articles commandés</h6>
        @foreach($commande->lignes as $ligne)
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom text-start">
            <div>
                <span class="fw-semibold">{{ $ligne->produit->libelle }}</span><br>
                <small class="text-muted">x{{ $ligne->quantite }} × {{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</small>
            </div>
            <span class="fw-bold">{{ number_format($ligne->somme_total, 0, ',', ' ') }} FCFA</span>
        </div>
        @endforeach

        <div class="d-flex gap-3 mt-4 justify-content-center">
            <a href="{{ route('commandes.index') }}" class="btn btn-outline-primary px-4">Mes commandes</a>
            <a href="{{ route('catalogue.index') }}" class="btn btn-google px-4">Continuer les achats</a>
        </div>
    </div>
</div>
@endsection
