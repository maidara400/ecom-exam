@extends('layouts.admin')
@section('title', 'Détail Commande')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.commandes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Commande : {{ $commande->reference }}</h5>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="table-card mb-4">
            <h6 class="fw-bold mb-3">Articles commandés</h6>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Produit</th><th>Prix unit.</th><th>Qté</th><th class="text-end">Total</th></tr>
                    </thead>
                    <tbody>
                        @foreach($commande->lignes as $ligne)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $ligne->produit->libelle }}</div>
                                <small class="text-muted">{{ $ligne->produit->categorie->libelle }}</small>
                            </td>
                            <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td>{{ $ligne->quantite }}</td>
                            <td class="text-end fw-semibold">{{ number_format($ligne->somme_total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="text-end fw-bold">Total TTC</td>
                            <td class="text-end fw-bold fs-5" style="color:#4285f4">{{ number_format($commande->total_ttc, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Changer le statut -->
        <div class="table-card">
            <h6 class="fw-bold mb-3">Changer le statut</h6>
            <form action="{{ route('admin.commandes.statut', $commande) }}" method="POST" class="d-flex gap-2 align-items-center">
                @csrf @method('PATCH')
                <select name="statut" class="form-select form-select-sm" style="max-width:200px">
                    @foreach(['en_attente','payee','en_traitement','expediee','livree','annulee'] as $s)
                        <option value="{{ $s }}" {{ $commande->statut === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-google btn-sm">Mettre à jour</button>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="table-card mb-3">
            <h6 class="fw-bold mb-3">Client</h6>
            <p class="mb-1 fw-semibold">{{ $commande->user->nom_complet }}</p>
            <p class="mb-1 text-muted small">{{ $commande->user->email }}</p>
            <p class="mb-0 text-muted small">{{ $commande->user->telephone }}</p>
        </div>
        @if($commande->adresse)
        <div class="table-card mb-3">
            <h6 class="fw-bold mb-2">Adresse de livraison</h6>
            <p class="mb-0 small">{{ $commande->adresse->adresse_ligne }}<br>{{ $commande->adresse->ville }}, {{ $commande->adresse->pays }}<br>{{ $commande->adresse->code_postal }}</p>
        </div>
        @endif
        <div class="table-card">
            <h6 class="fw-bold mb-2">Infos commande</h6>
            <div class="small">
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Date</span><span>{{ $commande->created_at->format('d/m/Y H:i') }}</span></div>
                <div class="d-flex justify-content-between mb-1"><span class="text-muted">Paiement</span><span>{{ str_replace('_',' ',$commande->mode_paiement) }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Vente</span>
                    @if($commande->vente)<span class="badge bg-success">Confirmée</span>@else<span class="badge bg-warning">En attente</span>@endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
