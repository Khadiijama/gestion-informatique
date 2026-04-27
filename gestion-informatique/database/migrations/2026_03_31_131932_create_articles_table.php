<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
        $table->string('designation'); // Ex: Cartouche d'encre, Souris, Clavier
        $table->string('reference')->nullable();
        $table->string('categorie')->nullable();
        $table->integer('quantite_stock')->default(0);
        $table->integer('seuil_minimum')->default(0);
        $table->string('fournisseur')->nullable();
        $table->integer('prix_unitaire')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
