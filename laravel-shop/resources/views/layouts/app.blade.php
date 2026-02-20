<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Google Card Shop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --google-blue: #4285f4; --google-green: #34a853; --google-yellow: #fbbc04; --google-red: #ea4335; }
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar-brand { font-weight: 800; font-size: 1.4rem; }
        .navbar-brand .g { color: var(--google-blue); }
        .navbar-brand .o1 { color: var(--google-red); }
        .navbar-brand .o2 { color: var(--google-yellow); }
        .navbar-brand .g2 { color: var(--google-blue); }
        .navbar-brand .l { color: var(--google-green); }
        .navbar-brand .e { color: var(--google-red); }
        .badge-cart { background: var(--google-red); }
        .btn-google { background: var(--google-blue); color: white; border: none; }
        .btn-google:hover { background: #2a75f3; color: white; }
        .card-produit { transition: transform .2s, box-shadow .2s; border: none; border-radius: 12px; }
        .card-produit:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
        .card-produit img { height: 180px; object-fit: cover; border-radius: 12px 12px 0 0; }
        .footer { background: #202124; color: #bdc1c6; }
        .alert { border-radius: 10px; }
    </style>
    @yield('styles')
</head>
<body>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('catalogue.index') }}">
            <span class="g">G</span><span class="o1">o</span><span class="o2">o</span><span class="g2">g</span><span class="l">l</span><span class="e">e</span>
            <span class="text-dark fw-normal ms-1">Card Shop</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalogue.*') ? 'active fw-semibold' : '' }}" href="{{ route('catalogue.index') }}">
                        <i class="bi bi-grid-3x3-gap me-1"></i>Catalogue
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                @auth
                    @if(auth()->user()->role === 'client')
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('panier.index') }}">
                                <i class="bi bi-cart3 fs-5"></i>
                                @php $nbPanier = auth()->user()->panier?->nombreArticles() ?? 0; @endphp
                                @if($nbPanier > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill badge-cart">{{ $nbPanier }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->prenom }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item" href="{{ route('profil.index') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
                                <li><a class="dropdown-item" href="{{ route('commandes.index') }}"><i class="bi bi-bag me-2"></i>Mes commandes</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @elseif(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Admin</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Déconnexion</button>
                            </form>
                        </li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-google btn-sm px-3" href="{{ route('register') }}">S'inscrire</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- FLASH MESSAGES -->
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

<!-- CONTENT -->
<main class="py-4">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="footer py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1 fw-semibold text-white">Google Card Shop</p>
        <p class="mb-0 small">Vente de cartes cadeaux Google Play &amp; YouTube Premium &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
