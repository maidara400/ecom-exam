@extends('layouts.app')
@section('title', $produit->libelle)
@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('catalogue.index') }}">Catalogue</a></li>
            <li class="breadcrumb-item active">{{ $produit->libelle }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-5">
            @if($produit->image)
                <img src="{{ asset('storage/' . $produit->image) }}" class="img-fluid rounded-4 shadow" alt="{{ $produit->libelle }}">
            @else
                <div class="bg-light rounded-4 d-flex align-items-center justify-content-center shadow" style="height:350px;font-size:8rem">🎴</div>
            @endif
        </div>
        <div class="col-md-7">
            <span class="badge bg-primary-subtle text-primary mb-2">{{ $produit->categorie->libelle }}</span>
            <h2 class="fw-bold">{{ $produit->libelle }}</h2>

            <div class="my-3">
                <span class="fs-2 fw-bold" style="color:#4285f4">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
            </div>

            <p class="text-muted">{{ $produit->description }}</p>

            <div class="mb-4">
                @if($produit->stock > 0)
                    <span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>En stock ({{ $produit->stock }} disponibles)</span>
                @else
                    <span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="bi bi-x-circle me-1"></i>Rupture de stock</span>
                @endif
            </div>

            @auth
                @if(auth()->user()->role === 'client' && $produit->stock > 0)
                    <form action="{{ route('panier.ajouter', $produit) }}" method="POST" class="d-flex gap-3 align-items-center">
                        @csrf
                        <div style="width:100px">
                            <input type="number" name="quantite" class="form-control text-center fw-bold" value="1" min="1" max="{{ min($produit->stock, 10) }}">
                        </div>
                        <button class="btn btn-google px-4 py-2 fw-semibold flex-grow-1">
                            <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                        </button>
                    </form>
                @elseif(!auth()->user()->role === 'client')
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-google px-5 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Connectez-vous pour acheter
                </a>
            @endauth
        </div>
    </div>

    @if($similaires->isNotEmpty())
        <h5 class="fw-bold mt-5 mb-3">Produits similaires</h5>
        <div class="row g-4">
            @foreach($similaires as $s)
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-produit h-100 shadow-sm">
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:140px;border-radius:12px 12px 0 0;font-size:3rem">🎴</div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-1">{{ $s->libelle }}</h6>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="fw-bold text-primary">{{ number_format($s->prix, 0, ',', ' ') }} FCFA</span>
                                <a href="{{ route('catalogue.show', $s) }}" class="btn btn-outline-primary btn-sm">Voir</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
