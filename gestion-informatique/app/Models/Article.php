<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'designation', 
        'reference', 
        'categorie', 
        'quantite_stock', // <--- Doit correspondre à la migration
        'seuil_minimum',  // <--- Doit correspondre à la migration
        'fournisseur', 
        'prix_unitaire'
    ];

    public function decharges() { return $this->hasMany(Decharge::class, 'article_id'); }
}