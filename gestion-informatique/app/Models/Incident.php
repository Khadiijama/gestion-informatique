<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'titre',
        'description',
        'demandeur',
        'entite_demandeur',
        'priorite',
        'statut',
        'equipment_id', // DB has 'equipment_id'
        'date_resolution'
    ];

    public function equipment() { return $this->belongsTo(Equipment::class, 'equipment_id'); }
}