@extends('layouts.app')
@section('title', 'Finaliser la commande')
@section('content')
<div class="container" style="max-width:900px">
    <h2 class="fw-bold mb-4"><i class="bi bi-credit-card me-2"></i>Finaliser ma commande</h2>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="{{ route('commandes.passer') }}" method="POST">
                    @csrf
                    <h5 class="fw-bold mb-3"><i class="bi bi-wallet2 me-2"></i>Mode de paiement</h5>
                    <div class="row g-3 mb-4">
                        @foreach(['carte' => ['Carte bancaire', 'credit-card'], 'mobile_money' => ['Mobile Money', 'phone'], 'virement' => ['Virement bancaire', 'bank']] as $val => [$label, $icon])
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="mode_paiement" id="pay_{{ $val }}" value="{{ $val }}" {{ old('mode_paiement', 'carte') === $val ? 'checked' : '' }}>
                            <label for="pay_{{ $val }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center py-3">
                                <i class="bi bi-{{ $icon }} fs-4 mb-1"></i>
                                <small class="fw-semibold">{{ $label }}</small>
                            </label>
                        </div>
                        @endforeach
                    </div>

                    @if($adresses->isNotEmpty())
                        <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2"></i>Adresse de livraison</h5>
                        @foreach($adresses as $adr)
                        <div class="form-check border rounded-3 p-3 mb-2">
                            <input class="form-check-input" type="radio" name="adresse_id" id="adr_{{ $adr->id }}"
                                   value="{{ $adr->id }}" {{ $adr->par_defaut ? 'checked' : '' }}>
                            <label class="form-check-label w-100" for="adr_{{ $adr->id }}">
                                <span class="fw-semibold">{{ $adr->ville }}, {{ $adr->pays }}</span><br>
                                <small class="text-muted">{{ $adr->adresse_ligne }}</small>
                            </label>
                        </div>
                        @endforeach
                    @else
                        <div class="alert alert-info small"><i class="bi bi-info-circle me-2"></i>Aucune adresse enregistrée. <a href="{{ route('profil.index') }}">Ajoutez-en une</a> depuis votre profil.</div>
                    @endif

                    <button type="submit" class="btn btn-google w-100 py-2 fw-semibold mt-3">
                        <i class="bi bi-check-circle me-2"></i>Confirmer la commande
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Votre commande</h5>
                @foreach($panier->panierProduits as $pp)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span class="fw-semibold">{{ $pp->produit->libelle }}</span><br>
                        <small class="text-muted">x{{ $pp->quantite }}</small>
                    </div>
                    <span class="fw-bold">{{ number_format($pp->sousTotal(), 0, ',', ' ') }} FCFA</span>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span style="color:#4285f4">{{ number_format($panier->total(), 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
