@extends('layouts.app')
@section('title', 'Mon Panier')
@section('content')
<div class="container" style="max-width:900px">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Mon Panier</h2>

    @if($panier->panierProduits->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <div style="font-size:4rem">🛒</div>
            <h5 class="mt-3">Votre panier est vide</h5>
            <p class="text-muted">Découvrez nos cartes cadeaux Google et ajoutez-en à votre panier !</p>
            <a href="{{ route('catalogue.index') }}" class="btn btn-google mt-2 mx-auto px-5">Voir le catalogue</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    @foreach($panier->panierProduits as $ligne)
                    <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:70px;height:70px;font-size:2rem">🎴</div>
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold mb-0">{{ $ligne->produit->libelle }}</h6>
                            <small class="text-muted">{{ $ligne->produit->categorie->libelle }}</small><br>
                            <span class="fw-bold" style="color:#4285f4">{{ number_format($ligne->produit->prix, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div style="width:90px">
                            <form action="{{ route('panier.quantite', $ligne) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="number" name="quantite" value="{{ $ligne->quantite }}" min="1" max="{{ $ligne->produit->stock }}"
                                       class="form-control form-control-sm text-center"
                                       onchange="this.form.submit()">
                            </form>
                        </div>
                        <div class="text-end" style="min-width:90px">
                            <div class="fw-bold">{{ number_format($ligne->sousTotal(), 0, ',', ' ') }} FCFA</div>
                            <form action="{{ route('panier.supprimer', $ligne) }}" method="POST" class="mt-1">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm py-0 px-2"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('catalogue.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Continuer les achats</a>
                        <form action="{{ route('panier.vider') }}" method="POST" class="ms-auto">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Vider le panier ?')">
                                <i class="bi bi-trash me-1"></i>Vider
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top:80px">
                    <h5 class="fw-bold mb-3">Récapitulatif</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Sous-total</span>
                        <span>{{ number_format($panier->total(), 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Livraison</span>
                        <span class="text-success fw-semibold">Gratuite</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-5" style="color:#4285f4">{{ number_format($panier->total(), 0, ',', ' ') }} FCFA</span>
                    </div>
                    <a href="{{ route('commandes.checkout') }}" class="btn btn-google w-100 py-2 fw-semibold">
                        <i class="bi bi-credit-card me-2"></i>Passer la commande
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
