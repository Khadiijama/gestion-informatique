<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $fillable = [
        'equipment_id', // Note: 'equipment' without 'e' in middle as in DB
        'utilisateur_id',
        'nom_utilisateur',
        'matricule',
        'entite',
        'localite',
        'date_affectation',
        'date_retour',
        'remarque',
    ];

    public function equipment() { return $this->belongsTo(Equipment::class, 'equipment_id'); }
    public function utilisateur() { return $this->belongsTo(Utilisateur::class, 'utilisateur_id'); }
}