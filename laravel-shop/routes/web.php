<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProduitController as AdminProduitController;
use App\Http\Controllers\Admin\CategorieController as AdminCategorieController;
use App\Http\Controllers\Admin\CommandeController as AdminCommandeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/* ─────────────────────────────────────────
   ROUTES PUBLIQUES
───────────────────────────────────────── */
Route::get('/', fn() => redirect()->route('catalogue.index'))->name('home');

Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::get('/catalogue/{produit}', [CatalogueController::class, 'show'])->name('catalogue.show');

/* ─────────────────────────────────────────
   AUTHENTIFICATION
───────────────────────────────────────── */
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

/* ─────────────────────────────────────────
   ESPACE CLIENT (connecté, rôle client)
───────────────────────────────────────── */
Route::middleware(['auth', 'role:client'])->group(function () {
    // Panier
    Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
    Route::post('/panier/ajouter/{produit}', [PanierController::class, 'ajouter'])->name('panier.ajouter');
    Route::delete('/panier/supprimer/{ligne}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
    Route::patch('/panier/quantite/{ligne}', [PanierController::class, 'modifierQte'])->name('panier.quantite');
    Route::post('/panier/vider', [PanierController::class, 'vider'])->name('panier.vider');

    // Commandes
    Route::get('/checkout', [CommandeController::class, 'checkout'])->name('commandes.checkout');
    Route::post('/checkout/passer', [CommandeController::class, 'passer'])->name('commandes.passer');
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::get('/mes-commandes/{commande}', [CommandeController::class, 'show'])->name('commandes.show');
    Route::get('/commandes/confirmation/{commande}', [CommandeController::class, 'confirmation'])->name('commandes.confirmation');

    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::patch('/profil/mot-de-passe', [ProfilController::class, 'changerMotDePasse'])->name('profil.password');
    Route::post('/profil/adresse', [ProfilController::class, 'ajouterAdresse'])->name('profil.adresse.ajouter');
    Route::delete('/profil/adresse/{adresse}', [ProfilController::class, 'supprimerAdresse'])->name('profil.adresse.supprimer');
});

/* ─────────────────────────────────────────
   ESPACE ADMIN
───────────────────────────────────────── */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Produits CRUD
    Route::get('/produits', [AdminProduitController::class, 'index'])->name('produits.index');
    Route::get('/produits/create', [AdminProduitController::class, 'create'])->name('produits.create');
    Route::post('/produits', [AdminProduitController::class, 'store'])->name('produits.store');
    Route::get('/produits/{produit}/edit', [AdminProduitController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{produit}', [AdminProduitController::class, 'update'])->name('produits.update');
    Route::delete('/produits/{produit}', [AdminProduitController::class, 'destroy'])->name('produits.destroy');
    Route::patch('/produits/{produit}/toggle', [AdminProduitController::class, 'toggleActif'])->name('produits.toggle');

    // Catégories CRUD
    Route::get('/categories', [AdminCategorieController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategorieController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategorieController::class, 'store'])->name('categories.store');
    Route::get('/categories/{categorie}/edit', [AdminCategorieController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{categorie}', [AdminCategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{categorie}', [AdminCategorieController::class, 'destroy'])->name('categories.destroy');

    // Commandes
    Route::get('/commandes', [AdminCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/{commande}', [AdminCommandeController::class, 'show'])->name('commandes.show');
    Route::patch('/commandes/{commande}/statut', [AdminCommandeController::class, 'updateStatut'])->name('commandes.statut');

    // Utilisateurs
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggleActif'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
