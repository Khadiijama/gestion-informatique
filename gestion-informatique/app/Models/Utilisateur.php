<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'service',
        'telephone',
        'email',
    ];

    public function affectations() { return $this->hasMany(Affectation::class, 'utilisateur_id'); }
    public function incidents() { return $this->hasMany(Incident::class, 'utilisateur_id'); }
    public function decharges() { return $this->hasMany(Decharge::class, 'utilisateur_id'); }
}