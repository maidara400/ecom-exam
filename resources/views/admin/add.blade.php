@extends('layouts.admin.squellette')
@section('title', 'Ajouter un utilisateur - Admin')
@section('content')

<div class="content">
  <div class="form-container">
    <!-- Header -->
    <div class="form-header">
      <div>
        <h1 class="form-title">Ajouter un utilisateur</h1>
        <p class="form-subtitle">Créez un nouveau compte utilisateur</p>
      </div>
      <a href="" class="btn-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Retour
      </a>
    </div>

    <!-- Form Card -->
    <div class="form-card">
      <form action="{{ route('admin.store') }}" method="POST">
        @csrf
        
        <div class="form-grid">
          <!-- Nom -->
          <div class="form-group">
            <label for="name" class="form-label">
              Nom complet
              <span class="required">*</span>
            </label>
            <input 
              type="text" 
              class="form-input" 
              id="name" 
              name="name" 
              placeholder="Ex: Aïssatou Diallo"
              value="{{ old('name') }}"
              required
            >
            @error('name')
              <span class="form-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="email" class="form-label">
              Adresse email
              <span class="required">*</span>
            </label>
            <input 
              type="email" 
              class="form-input" 
              id="email" 
              name="email" 
              placeholder="exemple@email.com"
              value="{{ old('email') }}"
              required
            >
            @error('email')
              <span class="form-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Téléphone -->
          <div class="form-group">
            <label for="telephone" class="form-label">
              Téléphone
              <span class="required">*</span>
            </label>
            <input 
              type="tel" 
              class="form-input" 
              id="telephone" 
              name="telephone" 
              placeholder="Ex: +221 77 123 45 67"
              value="{{ old('telephone') }}"
              required
            >
            @error('telephone')
              <span class="form-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Rôle -->
          <div class="form-group">
            <label for="role" class="form-label">
              Rôle
              <span class="required">*</span>
            </label>
            <select class="form-select" id="role" name="role" required>
              <option value="" class="">Sélectionner un rôle</option>
              <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Utilisateur</option>
              <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
            </select>
            @error('role')
              <span class="form-error">{{ $error }}</span>
            @enderror
          </div>
        </div>

        <div class="form-grid">
          <!-- Mot de passe -->
          <div class="form-group">
            <label for="password" class="form-label">
              Mot de passe
              <span class="required">*</span>
            </label>
            <input 
              type="password" 
              class="form-input" 
              id="password" 
              name="password" 
              placeholder="••••••••"
              required
            >
            <small class="form-hint">Minimum 8 caractères</small>
            @error('password')
              <span class="form-error">{{ $message }}</span>
            @enderror
          </div>

          
        </div>

        <!-- Actions -->
        <div class="form-actions">
          <a href="" class="btn btn-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
              <circle cx="8.5" cy="7" r="4"/>
              <line x1="20" y1="8" x2="20" y2="14"/>
              <line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
            Créer l'utilisateur
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection