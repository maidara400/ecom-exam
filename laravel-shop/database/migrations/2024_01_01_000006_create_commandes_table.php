<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('adresse_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('statut', ['en_attente', 'payee', 'en_traitement', 'expediee', 'livree', 'annulee'])->default('en_attente');
            $table->string('mode_paiement')->default('carte');
            $table->decimal('total_ttc', 10, 2)->default(0);
            $table->string('reference')->unique();
            $table->timestamps();
        });

        Schema::create('ligne_commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained()->onDelete('cascade');
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 10, 2);
            $table->decimal('remise', 5, 2)->default(0);
            $table->decimal('somme_total', 10, 2);
            $table->timestamps();
        });

        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->unique()->constrained()->onDelete('cascade');
            $table->enum('statut', ['completee', 'remboursee', 'litige'])->default('completee');
            $table->timestamp('date_vente')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ventes');
        Schema::dropIfExists('ligne_commandes');
        Schema::dropIfExists('commandes');
    }
};
