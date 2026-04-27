<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('designation');
            $table->string('marque')->nullable();
            $table->string('modele')->nullable();
            $table->string('code_onee')->nullable();
            $table->string('numero_serie')->nullable();
            $table->string('statut')->default('En service');
            $table->text('remarque')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('equipment');
    }
};