@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="container" style="max-width:450px">
    <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
        <div class="text-center mb-4">
            <div style="font-size:2.5rem">🎴</div>
            <h4 class="fw-bold mt-2">Connexion</h4>
            <p class="text-muted small">Accédez à votre compte Google Card Shop</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="vous@exemple.com" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Mot de passe</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label for="remember" class="form-check-label small">Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn btn-google w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>
        </form>
        <hr>
        <p class="text-center small text-muted mb-0">
            Pas encore de compte ? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">S'inscrire</a>
        </p>
    </div>
</div>
@endsection
