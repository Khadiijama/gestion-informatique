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
    Schema::create('interventions', function (Blueprint $table) {
        $table->id();
        $table->string('titre');
        $table->text('description_intervention');
        $table->string('prestataire'); // Nom de la société de maintenance
         $table->enum('statut',['en_cours','terminee'])->default('en_cours');
        $table->foreignId('equipment_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('incident_id')->nullable()->constrained()->nullOnDelete(); // Lien avec un incident si nécessaire
        $table->date('date_intervention');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
