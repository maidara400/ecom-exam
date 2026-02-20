@extends('layouts.app')
@section('title', 'Catalogue')
@section('content')
<div class="container">
    <!-- Hero Banner -->
    <div class="rounded-4 p-5 mb-5 text-white text-center" style="background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);">
        <div style="font-size:3rem">🎴</div>
        <h1 class="fw-bold mt-2">Google Card Shop</h1>
        <p class="lead opacity-90 mb-0">Achetez vos cartes cadeaux Google Play &amp; YouTube Premium en toute sécurité</p>
    </div>

    <div class="row g-4">
        <!-- Sidebar filtres -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 sticky-top" style="top:80px">
                <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2"></i>Filtrer</h6>
                <form action="{{ route('catalogue.index') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Rechercher</label>
                        <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Nom du produit...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catégorie</label>
                        <select name="categorie" class="form-select form-select-sm">
                            <option value="">Toutes</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('categorie') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->libelle }} ({{ $cat->produits_count ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-google btn-sm w-100"><i class="bi bi-search me-1"></i>Filtrer</button>
                    @if(request()->anyFilled(['q', 'categorie']))
                        <a href="{{ route('catalogue.index') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">Réinitialiser</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Grille produits -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="text-muted mb-0 small">{{ $produits->total() }} produit(s) trouvé(s)</p>
            </div>

            @if($produits->isEmpty())
                <div class="text-center py-5">
                    <div style="font-size:3rem">🔍</div>
                    <h5 class="mt-3 text-muted">Aucun produit trouvé</h5>
                    <a href="{{ route('catalogue.index') }}" class="btn btn-google mt-3">Voir tout le catalogue</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($produits as $produit)
                    <div class="col-sm-6 col-xl-4">
                        <div class="card card-produit h-100 shadow-sm">
                            @if($produit->image)
                                <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->libelle }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light" style="height:180px;border-radius:12px 12px 0 0;font-size:4rem">
                                    🎴
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column p-3">
                                <span class="badge bg-light text-secondary border mb-2 small">{{ $produit->categorie->libelle }}</span>
                                <h6 class="fw-bold mb-1">{{ $produit->libelle }}</h6>
                                <p class="text-muted small flex-grow-1">{{ Str::limit($produit->description, 60) }}</p>
                                <div class="d-flex align-items-center justify-content-between mt-2">
                                    <span class="fw-bold fs-5" style="color:#4285f4">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                    @if($produit->stock > 0)
                                        <span class="badge bg-success-subtle text-success small">En stock</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger small">Épuisé</span>
                                    @endif
                                </div>
                                <div class="mt-3 d-grid gap-2">
                                    <a href="{{ route('catalogue.show', $produit) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>Voir détails
                                    </a>
                                    @auth
                                        @if(auth()->user()->role === 'client' && $produit->stock > 0)
                                            <form action="{{ route('panier.ajouter', $produit) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-google btn-sm w-100"><i class="bi bi-cart-plus me-1"></i>Ajouter au panier</button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-google btn-sm">
                                            <i class="bi bi-cart-plus me-1"></i>Ajouter au panier
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $produits->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
