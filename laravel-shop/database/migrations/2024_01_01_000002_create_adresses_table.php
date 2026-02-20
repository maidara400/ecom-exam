<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('adresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('pays');
            $table->string('ville');
            $table->string('adresse_ligne')->nullable();
            $table->string('code_postal')->nullable();
            $table->boolean('par_defaut')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('adresses'); }
};
