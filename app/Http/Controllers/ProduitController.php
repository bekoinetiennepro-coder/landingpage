<?php

namespace App\Http\Controllers;

use App\Models\Accueil;
use App\Models\Category;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function homeprod(){
        $produit=Produit::All();
        $accueil=Accueil::All();
        $categories = Category::with('produits')->get();

        return view('home', compact('accueil','produit','categories'));
    }

    public function create()
    {
        $categories = Category::all();
         return view('admin.create', compact('categories'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'Libelle'=>'required|string|max:255',
            'image'=>'required|image|mimes:jpeg,png,jpg,svg,webp|max:5120',
            'prix'=>'required|string|max:25',
            'prix_promo'=>'nullable|string|max:25',
            'category_id'=>'required|exists:categories,id'

        ]);

        $produit = new Produit();
        if($request->hasFile('image')){
            $imagePath=$request->file('image')->store('produit','public');
            $produit->image=$imagePath;
        }
        $produit->Libelle=$request->input('Libelle');
        $produit->prix=$request->input('prix');
        $produit->prix_promo=$request->input('prix_promo');
        $produit->category_id = $request->category_id;

        $produit->save();
        return redirect()->route('listeproduit')->with('success', 'Produit Modifier avec succès !');


    }

    

    public function update($id){
        $categories = Category::all();
        $produit=Produit::find($id);
        return view('admin.update',compact('produit','categories'));
    }

    public function modif(Request $request ,$id){
        $request->validate([
            'Libelle'=>'required|string|max:225',
            'image'=>'image|mimes:jpeg,png,svg,jpg,webp|max:5120',
            'prix'=>'required|string|max:225',
            'prix_promo'=>'nullable|string|max:225',
            'category_id'=>'required|exists:categories,id',

        ]);
        $produit=Produit::find($id);
        if($request->hasFile('image')){
            $imagePath=$request->file('image')->store('produit','public');
            $produit->image=$imagePath;
        }
        $produit->Libelle=$request->input('Libelle');
        $produit->prix=$request->input('prix');
        $produit->prix_promo=$request->input('prix_promo');
        $produit->category_id = $request->category_id;

        $produit->update();
        return redirect()->route('listeproduit')->with('success', 'Produit Modifier avec succès !');


    }

     public function delete($id)
    {
        $produit=Produit::find($id);
        if (!$produit){
            return redirect()->back()->with('error', 'Gros non trouvé.');
        }
        $produit->delete();
        return redirect()->route('listeproduit')->with('success', 'Produit supprimé avec succès !');
    }
    

    public function listepro(){
        
        $produit = Produit::with('categorie')->get();
        return view('admin.liste', compact('produit'));

    }


    public function categorie($id)
    {
        $categorie = Category::with('produits')->findOrFail($id);

        return view('categorie_produits', compact('categorie'));
    }

    
   

}
