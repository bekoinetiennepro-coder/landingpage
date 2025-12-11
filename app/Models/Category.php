<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['libelle'];

    public function produits()
    {
        return $this->hasMany(Produit::class,'category_id');
    }
}
