<?php

namespace App\Http\Controllers;

use App\Models\Accueil;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function accueil()
    {

        $accueil = Accueil::all();
        return view('admin.accueil',compact('accueil'));
    }     
    public function add_accueil(Request $request) 
    {
        $request->validate([
            'image'=>'required|image|mimes:jpeg,png,svg,jpg,webp|max:5120' ,
            'description'=>'string|max:225'
        ]);
        $accueil=new Accueil();
        if($request->hasFile('image'))
        {
          $imagepath=$request->file('image')->store('accueil','public');
          $accueil->image=$imagepath;
        }
        $accueil->description=$request->input('description');
        $accueil->save();
        return redirect()->route('add_ac');

    }
    public function modif_acc($id){
        $accueil=Accueil::find($id);
        return view('admin.updateacc',compact('accueil'));
     }

    public function update_acc(Request $request,$id){
        $request->validate([
            'image'=>'image|mimes:jpg,png,svg,jpeg,webp|max:5120',
            'description'=>'required|string|max:225'
        ]);
         $accueil=Accueil::find($id);
        if($request->hasFile('image')){
            $imagePath=$request->file('image')->store('accueil','public');
            $accueil->image=$imagePath;
        }
        $accueil->description=$request->input('description');
        $accueil->update();
        return redirect()->route('add_ac')->with('success', 'Accueil Modifier avec succès !');

    }
}