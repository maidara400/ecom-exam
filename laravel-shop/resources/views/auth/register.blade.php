@extends('layouts.app')
@section('title', 'Inscription')
@section('content')
<div class="container" style="max-width:500px">
    <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
        <div class="text-center mb-4">
            <div style="font-size:2.5rem">🎴</div>
            <h4 class="fw-bold mt-2">Créer un compte</h4>
            <p class="text-muted small">Rejoignez Google Card Shop</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="row g-3">
                <div class="col-6">
                    <label class="form-label fw-semibold">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom') }}" required>
                    @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom') }}" required>
                    @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Mot de passe</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-google w-100 py-2 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>Créer mon compte
                    </button>
                </div>
            </div>
        </form>
        <hr>
        <p class="text-center small text-muted mb-0">
            Déjà inscrit ? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Se connecter</a>
        </p>
    </div>
</div>
@endsection
