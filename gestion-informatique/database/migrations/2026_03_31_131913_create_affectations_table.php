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
    Schema::create('affectations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('equipment_id')->constrained('equipment')->onDelete('cascade'); // Lien avec le matériel
        $table->string('nom_utilisateur'); // Le nom de l'employé
        $table->string('matricule')->nullable();
        $table->string('entite')->nullable(); // Ex: SP9/4
        $table->string('localite')->nullable(); // Ex: SETTAT
        $table->date('date_affectation');
        $table->date('date_retour')->nullable(); // Rempli quand le matériel est rendu
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};
