<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'contenu',
        'categorie_id',
        'publish'
    ];

    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }

}
