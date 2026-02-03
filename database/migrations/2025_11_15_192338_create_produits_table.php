<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_id')->constrained('categories')->cascadeOnDelete();
            $table->string('nom');
            $table->string('marque'); // Nike, Adidas...
            $table->string('modele')->nullable(); // Air Jordan 1, Yeezy...
            $table->string('couleur')->nullable();
            $table->string('taille')->nullable(); // ex: 42, US10
            $table->decimal('prix', 10, 2)->check('prix > 0');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('produits');
    }
};
