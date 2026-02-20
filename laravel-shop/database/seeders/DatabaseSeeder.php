<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Commande;
use App\Models\LigneCommande;
use App\Models\Panier;
use App\Models\PanierProduit;
use App\Models\Produit;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN ────────────────────────────────────
        $admin = User::create([
            'nom'      => 'Admin',
            'prenom'   => 'Super',
            'email'    => 'admin@demo.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── CLIENT ───────────────────────────────────
        $client = User::create([
            'nom'      => 'Diallo',
            'prenom'   => 'Amadou',
            'email'    => 'client@demo.com',
            'password' => Hash::make('password'),
            'role'     => 'client',
        ]);

        // ── CATEGORIES ───────────────────────────────
        $googlePlay = Categorie::create([
            'libelle'     => 'Google Play',
            'description' => 'Cartes cadeaux pour achats sur le Google Play Store (apps, jeux, films, musique)',
            'slug'        => 'google-play',
            'actif'       => true,
        ]);

        $youtube = Categorie::create([
            'libelle'     => 'YouTube Premium',
            'description' => 'Abonnements YouTube Premium et YouTube Music',
            'slug'        => 'youtube-premium',
            'actif'       => true,
        ]);

        $googleOne = Categorie::create([
            'libelle'     => 'Google One',
            'description' => 'Stockage cloud et avantages Google One',
            'slug'        => 'google-one',
            'actif'       => true,
        ]);

        // ── PRODUITS ─────────────────────────────────
        $produits = [
            // Google Play
            ['libelle' => 'Carte Google Play 1 000 FCFA',   'prix' => 1500,  'stock' => 50, 'categorie_id' => $googlePlay->id, 'description' => 'Crédit de 1 000 FCFA pour le Google Play Store. Valable pour apps, jeux, films et livres.'],
            ['libelle' => 'Carte Google Play 5 000 FCFA',   'prix' => 5500,  'stock' => 40, 'categorie_id' => $googlePlay->id, 'description' => 'Crédit de 5 000 FCFA pour le Google Play Store.'],
            ['libelle' => 'Carte Google Play 10 000 FCFA',  'prix' => 10500, 'stock' => 30, 'categorie_id' => $googlePlay->id, 'description' => 'Crédit de 10 000 FCFA, idéal pour les gros achats sur le Play Store.'],
            ['libelle' => 'Carte Google Play 25 000 FCFA',  'prix' => 26000, 'stock' => 20, 'categorie_id' => $googlePlay->id, 'description' => 'Crédit premium de 25 000 FCFA pour le Google Play Store.'],
            ['libelle' => 'Carte Google Play 50 000 FCFA',  'prix' => 52000, 'stock' => 10, 'categorie_id' => $googlePlay->id, 'description' => 'Carte cadeau maximale de 50 000 FCFA pour le Play Store.'],
            // YouTube Premium
            ['libelle' => 'YouTube Premium 1 mois',         'prix' => 4000,  'stock' => 60, 'categorie_id' => $youtube->id, 'description' => "1 mois de YouTube Premium : pas de publicités, téléchargements, YouTube Music inclus."],
            ['libelle' => 'YouTube Premium 3 mois',         'prix' => 11000, 'stock' => 45, 'categorie_id' => $youtube->id, 'description' => '3 mois de YouTube Premium au meilleur prix.'],
            ['libelle' => 'YouTube Premium 1 an',           'prix' => 40000, 'stock' => 25, 'categorie_id' => $youtube->id, 'description' => '12 mois de YouTube Premium, soit 2 mois offerts par rapport au mensuel.'],
            // Google One
            ['libelle' => 'Google One 100 Go – 1 mois',     'prix' => 1000,  'stock' => 70, 'categorie_id' => $googleOne->id, 'description' => '100 Go de stockage Google supplémentaire pour 1 mois.'],
            ['libelle' => 'Google One 200 Go – 1 mois',     'prix' => 2500,  'stock' => 50, 'categorie_id' => $googleOne->id, 'description' => '200 Go de stockage Google pour 1 mois.'],
            ['libelle' => 'Google One 2 To – 1 mois',       'prix' => 10000, 'stock' => 30, 'categorie_id' => $googleOne->id, 'description' => '2 To de stockage cloud Google pour 1 mois.'],
        ];

        foreach ($produits as $data) {
            Produit::create(array_merge($data, ['actif' => true]));
        }

        // ── PANIER CLIENT ─────────────────────────────
        $panier = Panier::create(['user_id' => $client->id, 'statut' => 'actif']);
        PanierProduit::create(['panier_id' => $panier->id, 'produit_id' => 1, 'quantite' => 2]);

        // ── COMMANDE EXEMPLE ──────────────────────────
        $commande = Commande::create([
            'user_id'       => $client->id,
            'adresse_id'    => null,
            'statut'        => 'livree',
            'mode_paiement' => 'mobile_money',
            'total_ttc'     => 5500,
            'reference'     => 'GCS-' . strtoupper(uniqid()),
        ]);

        LigneCommande::create([
            'commande_id'   => $commande->id,
            'produit_id'    => 2,
            'quantite'      => 1,
            'prix_unitaire' => 5500,
            'remise'        => 0,
            'somme_total'   => 5500,
        ]);

        Vente::create(['commande_id' => $commande->id, 'statut' => 'completee']);

        echo "✅ Seeder exécuté avec succès !\n";
        echo "   Admin  : admin@demo.com / password\n";
        echo "   Client : client@demo.com / password\n";
    }
}
