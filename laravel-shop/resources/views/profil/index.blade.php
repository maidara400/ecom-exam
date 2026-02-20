@extends('layouts.app')
@section('title', 'Mon Profil')
@section('content')
<div class="container" style="max-width:900px">
    <h2 class="fw-bold mb-4"><i class="bi bi-person-circle me-2"></i>Mon Profil</h2>

    <div class="row g-4">
        <!-- Informations personnelles -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="bi bi-person me-2"></i>Informations personnelles</h5>
                <form action="{{ route('profil.update') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="{{ $user->prenom }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ $user->nom }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ $user->telephone }}">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-google w-100">Enregistrer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Changer mot de passe -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-lock me-2"></i>Mot de passe</h5>
                <form action="{{ route('profil.password') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-outline-danger w-100">Changer le mot de passe</button>
                </form>
            </div>
        </div>

        <!-- Adresses -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2"></i>Mes adresses</h5>
                <div class="row g-3 mb-4">
                    @forelse($user->adresses as $adr)
                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100 position-relative">
                            @if($adr->par_defaut)
                                <span class="badge bg-primary position-absolute top-0 end-0 m-2">Défaut</span>
                            @endif
                            <div class="fw-semibold">{{ $adr->ville }}, {{ $adr->pays }}</div>
                            <div class="text-muted small">{{ $adr->adresse_ligne }}</div>
                            <div class="text-muted small">{{ $adr->code_postal }}</div>
                            <form action="{{ route('profil.adresse.supprimer', $adr) }}" method="POST" class="mt-2">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    @empty
                        <p class="text-muted small">Aucune adresse enregistrée.</p>
                    @endforelse
                </div>
                <hr>
                <h6 class="fw-semibold mb-3">Ajouter une adresse</h6>
                <form action="{{ route('profil.adresse.ajouter') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="pays" class="form-control" placeholder="Pays" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="ville" class="form-control" placeholder="Ville" required>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="adresse_ligne" class="form-control" placeholder="Adresse">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="code_postal" class="form-control" placeholder="Code postal">
                        </div>
                        <div class="col-auto">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="par_defaut" id="par_defaut">
                                <label for="par_defaut" class="form-check-label small">Adresse par défaut</label>
                            </div>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-google">Ajouter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
