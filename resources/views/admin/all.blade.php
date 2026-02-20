@extends('layouts.admin.squellette')
@section('title', 'Utilisateurs - Admin')
@section('content')

<div class="content">
  <!-- Header -->
  <div class="page-header">
    <div>
      <h1 class="page-title">Utilisateurs</h1>
      <p class="page-subtitle">Gérez les comptes utilisateurs et administrateurs</p>
    </div>
    <a href="{{ route('admin.add') }}" class="btn btn-primary">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
        <circle cx="8.5" cy="7" r="4"/>
        <line x1="20" y1="8" x2="20" y2="14"/>
        <line x1="23" y1="11" x2="17" y2="11"/>
      </svg>
      Ajouter un utilisateur
    </a>
  </div>

  <!-- Stats Cards -->
  <div class="stats-row">
    <div class="stat-mini">
      <div class="stat-mini-icon" style="background: rgba(0,194,255,0.1); color: var(--accent);">
        👥
      </div>
      <div class="stat-mini-info">
        <div class="stat-mini-value"></div>
        <div class="stat-mini-label">Total utilisateurs</div>
      </div>
    </div>

    <div class="stat-mini">
      <div class="stat-mini-icon" style="background: rgba(0,229,160,0.1); color: var(--green);">
        👤
      </div>
      <div class="stat-mini-info">
        <div class="stat-mini-value"></div>
        <div class="stat-mini-label">Clients</div>
      </div>
    </div>

    <div class="stat-mini">
      <div class="stat-mini-icon" style="background: rgba(167,139,250,0.1); color: var(--purple);">
        🔐
      </div>
      <div class="stat-mini-info">
        <div class="stat-mini-value"></div>
        <div class="stat-mini-label">Administrateurs</div>
      </div>
    </div>

    <div class="stat-mini">
      <div class="stat-mini-icon" style="background: rgba(255,159,67,0.1); color: var(--orange);">
        📅
      </div>
      <div class="stat-mini-info">
        <div class="stat-mini-value"></div>
        <div class="stat-mini-label">Nouveaux ce mois</div>
      </div>
    </div>
  </div>

  <!-- Table Card -->
  <div class="card">
    <!-- Search & Filter -->
    <div class="table-toolbar">
      <div class="search-box">
        <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/>
          <path d="M21 21l-4.35-4.35"/>
        </svg>
        <input 
          type="text" 
          class="search-input" 
          placeholder="Rechercher par nom, email..."
          id="searchInput"
          onkeyup="filterTable()"
        >
      </div>

      <div class="filter-group">
        <select class="filter-select" id="roleFilter" onchange="filterTable()">
          <option value="">Tous les rôles</option>
          <option value="admin">Admin</option>
          <option value="user">Utilisateur</option>
        </select>

        <button class="icon-btn" title="Exporter">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
          </svg>
        </button>

        <button class="icon-btn" title="Actualiser" onclick="location.reload()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 4 23 10 17 10"/>
            <polyline points="1 20 1 14 7 14"/>
            <path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="table-wrap">
      <table id="usersTable">
        <thead>
          <tr>
            <th>Utilisateur</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Rôle</th>
            <th>Inscrit le</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
          <tr>
            <!-- Utilisateur -->
            <td>
              <div class="td-user">
                <div class="user-avatar" style="background: linear-gradient(135deg, {{ $user->avatarColor1 ?? '#e63946' }}, {{ $user->avatarColor2 ?? '#ff6b6b' }});">
                  {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="user-details">
                  <div class="user-name">{{ $user->name }}</div>
                  <div class="user-id">#{{ $user->id }}</div>
                </div>
              </div>
            </td>

            <!-- Email -->
            <td>
              <div class="td-email">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                  <polyline points="22,6 12,13 2,6"/>
                </svg>
                {{ $user->email }}
              </div>
            </td>

            <!-- Téléphone -->
            <td>
              <div class="td-phone">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                </svg>
                {{ $user->telephone }}
              </div>
            </td>

            <!-- Rôle -->
            <td>
              @if($user->role === 'admin')
                <span class="role-badge role-admin">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                  </svg>
                  Admin
                </span>
              @else
                <span class="role-badge role-user">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                  </svg>
                  Utilisateur
                </span>
              @endif
            </td>

            <!-- Date -->
            <td class="td-date">
              {{ $user->created_at->format('d/m/Y') }}
              <span class="td-time">{{ $user->created_at->format('H:i') }}</span>
            </td>

            <!-- Actions -->
            <td>
              <div class="table-actions">
                <a href="" class="action-btn action-edit" title="Modifier">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                </a>

                <a href="" class="action-btn action-view" title="Voir">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                  </svg>
                </a>

                <button 
                  class="action-btn action-delete" 
                  title="Supprimer"
                  onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')"
                >
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                    <line x1="10" y1="11" x2="10" y2="17"/>
                    <line x1="14" y1="11" x2="14" y2="17"/>
                  </svg>
                </button>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="empty-state">
              <div class="empty-icon">👥</div>
              <div class="empty-text">Aucun utilisateur trouvé</div>
              <a href="{{ route('admin.create') }}" class="btn btn-primary btn-sm">Créer le premier utilisateur</a>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="table-footer">
      <div class="table-info">
        {{-- Affichage de {{ $users->firstItem() ?? 0 }} à {{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} utilisateurs --}}
      </div>
      <div class="pagination">
        {{-- {{ $users->links() }} --}}
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal (simple) -->
<form id="deleteForm" method="POST" style="display: none;">
  @csrf
  @method('DELETE')
</form>

<script>
/* ── FILTER TABLE ── */
function filterTable() {
  const searchInput = document.getElementById('searchInput').value.toLowerCase();
  const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
  const table = document.getElementById('usersTable');
  const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

  for (let row of rows) {
    const name = row.cells[0]?.textContent.toLowerCase() || '';
    const email = row.cells[1]?.textContent.toLowerCase() || '';
    const role = row.cells[3]?.textContent.toLowerCase() || '';

    const matchSearch = name.includes(searchInput) || email.includes(searchInput);
    const matchRole = roleFilter === '' || role.includes(roleFilter);

    row.style.display = (matchSearch && matchRole) ? '' : 'none';
  }
}

/* ── CONFIRM DELETE ── */
function confirmDelete(userId, userName) {
  if (confirm(`Êtes-vous sûr de vouloir supprimer l'utilisateur "${userName}" ?\n\nCette action est irréversible.`)) {
    const form = document.getElementById('deleteForm');
    form.action = `/admin/users/${userId}`;
    form.submit();
  }
}
</script>

@endsection