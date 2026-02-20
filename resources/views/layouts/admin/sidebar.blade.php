<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">🛒</div>
    <div class="logo-text">Ecom<span>Admin</span></div>
  </div>

  <nav class="sidebar-nav">
    <span class="nav-label">Principal</span>

    <a class="nav-item active" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Tableau de bord
    </a>

    <a class="nav-item" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
      Commandes
      <span class="nav-badge">12</span>
    </a>

    <!-- Dropdown Admin -->
    <div class="nav-dropdown">
      <button class="nav-item dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="2" y="3" width="20" height="14" rx="2"/>
          <path d="M8 21h8M12 17v4"/>
        </svg>
        Admin
        <svg class="nav-arrow ms-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="6 9 12 15 18 9"/>
        </svg>
      </button>
      
      <ul class="dropdown-menu">
        <li><a class="dropdown-item " href="">Tous les Admins</a></li>
        <li><a class="dropdown-item" href="{{ route('admin.add') }}">Ajouter un admin</a></li>
      </ul>
    </div>


     <!-- Dropdown Produits -->
    <div class="nav-dropdown">
      <button class="nav-item dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="2" y="3" width="20" height="14" rx="2"/>
          <path d="M8 21h8M12 17v4"/>
        </svg>
        Produits
        <svg class="nav-arrow ms-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="6 9 12 15 18 9"/>
        </svg>
      </button>
      
      <ul class="dropdown-menu">
        <li><a class="dropdown-item " href="">Tous les produits</a></li>
        <li><a class="dropdown-item" href="">Ajouter un produit</a></li>
      </ul>
    </div>

    <!-- Dropdown Catégories -->
<div class="nav-dropdown">
  <button class="nav-item nav-dropdown-toggle" type="button" onclick="toggleDropdown(this)">
    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M4 6h16M4 12h16M4 18h7"/>
    </svg>
    Catégories
    <svg class="nav-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <polyline points="6 9 12 15 18 9"/>
    </svg>
  </button>
  
  <div class="dropdown-menu">
    <a class="dropdown-item" href="">Toutes les catégories</a>
    <a class="dropdown-item" href="">Ajouter une catégorie</a>
  </div>
</div>


    <a class="nav-item" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
      Clients
    </a>

    <a class="nav-item" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
      Paniers
      <span class="nav-badge green">5</span>
    </a>

    <span class="nav-label">Catalogue</span>

    <a class="nav-item" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
      Catégories
    </a>

    <a class="nav-item" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      Ventes
    </a>

    <span class="nav-label">Système</span>

    <a class="nav-item" href="#">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14"/></svg>
      Paramètres
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="avatar">AD</div>
      <div class="user-info">
        <div class="user-name">Admin Diallo</div>
        <div class="user-role">Super Admin</div>
      </div>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4a5568" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
    </div>
  </div>
</aside>

