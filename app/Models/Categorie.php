<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable= [
        'libelle_categorie'
    ];

    public function articles(){
        return $this->hasMany(Article::class);
    }
}
