<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = [
        'designation',
        'marque',
        'modele',
        'code_onee',
        'numero_serie',
        'statut',
        'remarque',
    ];

    public function affectations() { return $this->hasMany(Affectation::class, 'equipment_id'); }
    public function incidents() { return $this->hasMany(Incident::class, 'equipment_id'); }
    public function interventions() { return $this->hasMany(Intervention::class, 'equipment_id'); }
}