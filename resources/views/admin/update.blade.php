@extends('admin.layaouts.temp')

@section('content')

    @section('content') 
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6">
            <img src="{{asset('images/logo1.png')}}" alt="" class="w-100" style="height: 380px; margin-top: 20px;">
        </div>
        <div class="col-sm-6">
                <h1>Modifier un Demi Gros</h1>
             <form action="{{ route('update_Prod', $produit->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
            <input type="hidden" name="id" value="{{ $produit->id }}" style="display: none">
        <div>
            <input type="text" name="id" class="form-control" value="{{$produit->id}}" style="display: none">
        </div>
         <div class="mb-3">
            <label for="libelle" class="form-label">Image</label>
            <input type="file" class="form-control" id="libelle" name="image" accept="image/*" >
                    @if($produit->image)
                            <div class="mt-2">
                                <p>Image actuelle :</p>
                                <img src="{{ asset('storage/' . $produit->image) }}" alt="Image du service" style="max-width: 200px; max-height: 200px;">
                            </div>
                        @endif
        </div>
         <div class="mb-3">
            <label for="Libelle" class="form-label">LIBELLE</label>
            <input type="text" class="form-control" id="Libelle" name="Libelle" value="{{ $produit->Libelle }}" >
        </div>
         <div class="mb-3">
            <label for="prix" class="form-label">PRIX</label>
            <input type="text" class="form-control" id="prix" name="prix" value="{{ $produit->prix }}" >
        </div>
        <div class="mb-3">
            <label for="prix_promo" class="form-label">PRIX PROMO</label>
            <input type="text" class="form-control" id="prix_promo" name="prix_promo" value="{{ $produit->prix_promo }}" >
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Catégorie</label>
            <select name="category_id" class="form-control">
                <option value="">-- Choisir --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->libelle }}</option>
                @endforeach
            </select>
        </div>
        <div class="text-center">
           <button type="submit" class="btn btn-primary">Modifier</button>
        </div>
    </form>
        </div>
    </div>
    </div>
    
@endsection