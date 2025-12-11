<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;


#gestion de l'accueil
route::get('/',[ ProduitController::class,'homeprod']);
route::get('accueil',[AccueilController::class,'accueil']);
route::post('accueil',[AccueilController::class,'add_accueil'])->name('add_ac');

route::get('mdoif/acc/{id}',[AccueilController::class,'modif_acc']);
route::post('update/acc/{id}',[AccueilController::class,'update_acc'])->name('update_acc');
route::get('delete_acc',[AccueilController::class,'delete_acc']);


#getsion des produits
route::get('createProd',[ProduitController::class,'create']);
route::post('addProd',[ProduitController::class,'store'])->name('Add_produit');
Route::get('modifier/{id}',[ProduitController::class,'update']);
route::post('udpateprod/{id}',[ProduitController::class,'modif'])->name('update_Prod');
route::get('sup/{id}',[ProduitController::class,'delete']);
route::get('liste',[ProduitController::class,'listepro'])->name('listeproduit');


#gestion des categories

Route::get('categories', [CategorieController::class, 'index'])->name('listecate');
Route::post('categories', [CategorieController::class, 'store'])->name('Add.produit_cat');
Route::get('modifier_cat/{id}',[CategorieController::class,'update_cat']);
route::post('udpateprod_cat/{id}',[CategorieController::class,'modif_cat'])->name('update.Prod_cat');
route::get('sup_cat/{id}',[CategorieController::class,'delete_cat']);



#gestion des details

Route::get('/categorie/{id}', [ProduitController::class, 'categorie'])
     ->name('categorie.produits');

