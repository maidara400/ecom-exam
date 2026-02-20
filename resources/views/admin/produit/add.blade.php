@extends('layouts.admin.squellette')
@section('title', 'Ajouter un produit - Admin')
@section('content')
<style>
    /* ════════════════════════════════════
   FORM STYLES
════════════════════════════════════ */

</style>
<div class="content">
  <div class="form-container">
    <!-- Header -->
    <div class="form-header">
      <div>
        <h1 class="form-title">Ajouter un produit</h1>
        <p class="form-subtitle">Remplissez les informations du nouveau produit</p>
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
      <form action="" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-grid">
          <!-- Nom du produit -->
          <div class="form-group">
            <label for="name" class="form-label">
              Nom du produit
              <span class="required">*</span>
            </label>
            <input 
              type="text" 
              class="form-input" 
              id="name" 
              name="name" 
              placeholder="Ex: Robe Wax Premium"
              required
            >
          </div>

          <!-- Prix -->
          <div class="form-group">
            <label for="price" class="form-label">
              Prix (FCFA)
              <span class="required">*</span>
            </label>
            <input 
              type="number" 
              step="0.01" 
              class="form-input" 
              id="price" 
              name="price" 
              placeholder="15000"
              required
            >
          </div>
        </div>

        <!-- Description (full width) -->
        <div class="form-group">
          <label for="description" class="form-label">
            Description
            <span class="required">*</span>
          </label>
          <textarea 
            class="form-textarea" 
            id="description" 
            name="description" 
            rows="4" 
            placeholder="Décrivez le produit en détail..."
            required
          ></textarea>
        </div>

        <!-- Image Upload -->
        <div class="form-group">
          <label for="image" class="form-label">Image du produit</label>
          <input 
            type="file" 
            class="form-input-file" 
            id="image" 
            name="image"
            accept="image/*"
          >
        </div>

        <!-- Actions -->
        <div class="form-actions">
          <a href="" class="btn btn-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
              <polyline points="17 21 17 13 7 13 7 21"/>
              <polyline points="7 3 7 8 15 8"/>
            </svg>
            Ajouter le produit
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
