<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = ['libelle','image','prix','prix_promo'];

     public function categorie()
    {
        return $this->belongsTo(Category::class,'category_id');
    }
}
