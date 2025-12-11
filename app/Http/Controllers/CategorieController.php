<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
     public function index()
    {
        $categories = Category::all();
        return view('admin.categorie', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255'
        ]);

        $categorie= new Category();
        $categorie->libelle=$request->input('libelle');
        $categorie->save();

        return back()->with('success', 'Catégorie créée avec succès.');
    }
    
    public function update_cat($id){
        $categorie=Category::find($id);
        return view('admin.updat', compact('categorie'));
    }
    public function modif_cat(Request $request,$id){
        $request->validate([
            'libelle'=>'required|string|max:225',
        ]);
        $categorie = Category::find($id);
        $categorie->libelle=$request->input('libelle');
        $categorie->update();
        return redirect()->route('listecate');
    }
    public function delete_cat($id){

        $categorie=Category::find($id);
        if (!$categorie){
            return redirect()->back()->with('error', 'Gros non trouvé.');
        }
        $categorie->delete();
        return redirect()->route('listecate')->with('success', 'Produit supprimé avec succès !');
    }
}
