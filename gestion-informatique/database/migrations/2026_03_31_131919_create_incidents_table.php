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
    Schema::create('incidents', function (Blueprint $table) {
        $table->id();
        $table->string('titre');
        $table->text('description');
        $table->string('demandeur'); // Qui a signalé le problème
        $table->string('entite_demandeur')->nullable();
        $table->enum('priorite',['faible','moyenne','haute']);
        $table->enum('statut',['ouvert','en_cours','resolu'])->default('ouvert');
        $table->foreignId('equipment_id')->nullable()->constrained()->nullOnDelete(); // Matériel concerné (optionnel)
        $table->date('date_resolution')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
