<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decharge extends Model
{
    protected $fillable = [
        'date_decharge',
        'beneficiaire',
        'article_id',
        'quantite',
    ];

    public function article() { return $this->belongsTo(Article::class, 'article_id'); }
    public function utilisateur() { return $this->belongsTo(Utilisateur::class, 'utilisateur_id'); }
}