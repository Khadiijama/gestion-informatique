<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $fillable = [
        'titre',
        'description_intervention',
        'prestataire',
        'statut',
        'equipment_id',
        'incident_id',
        'date_intervention',
    ];

    public function equipment() { return $this->belongsTo(Equipment::class, 'equipment_id'); }
}