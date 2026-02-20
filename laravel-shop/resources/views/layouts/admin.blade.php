<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f1f3f4; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; min-height: 100vh; background: #202124; position: fixed; top:0; left:0; z-index:100; }
        .sidebar-brand { padding: 20px 24px; border-bottom: 1px solid #3c4043; }
        .sidebar-brand span { font-size: 1.2rem; font-weight: 800; color: #fff; }
        .sidebar-nav .nav-link { color: #bdc1c6; border-radius: 8px; margin: 2px 12px; padding: 10px 14px; transition: all .2s; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { background: #3c4043; color: #fff; }
        .sidebar-nav .nav-link i { width: 22px; }
        .sidebar-section { padding: 8px 24px; font-size: 0.72rem; text-transform: uppercase; color: #5f6368; letter-spacing: 1.5px; margin-top: 12px; }
        .main-content { margin-left: 260px; padding: 24px; }
        .topbar { background: white; border-radius: 12px; padding: 14px 20px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .stat-card { border-radius: 14px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,.07); transition: transform .2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display:flex; align-items:center; justify-content:center; font-size: 1.3rem; }
        .table-card { background: white; border-radius: 14px; box-shadow: 0 1px 6px rgba(0,0,0,.07); padding: 20px; }
        .badge { border-radius: 6px; }
    </style>
    @yield('styles')
</head>
<body>
<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <span>🎴 Admin Panel</span><br>
        <small class="text-secondary" style="font-size:.75rem;">Google Card Shop</small>
    </div>
    <nav class="sidebar-nav py-3">
        <div class="sidebar-section">Principal</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>

        <div class="sidebar-section">Catalogue</div>
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags me-2"></i>Catégories
        </a>
        <a href="{{ route('admin.produits.index') }}" class="nav-link {{ request()->routeIs('admin.produits.*') ? 'active' : '' }}">
            <i class="bi bi-gift me-2"></i>Produits
        </a>

        <div class="sidebar-section">Ventes</div>
        <a href="{{ route('admin.commandes.index') }}" class="nav-link {{ request()->routeIs('admin.commandes.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check me-2"></i>Commandes
        </a>

        <div class="sidebar-section">Utilisateurs</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i>Utilisateurs
        </a>

        <div class="sidebar-section">Site</div>
        <a href="{{ route('catalogue.index') }}" class="nav-link" target="_blank">
            <i class="bi bi-box-arrow-up-right me-2"></i>Voir le site
        </a>
        <form action="{{ route('logout') }}" method="POST" class="mx-3 mt-2">
            @csrf
            <button class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Déconnexion</button>
        </form>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<main class="main-content">
    <!-- Topbar -->
    <div class="topbar d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold text-muted">@yield('title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->nom_complet }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
