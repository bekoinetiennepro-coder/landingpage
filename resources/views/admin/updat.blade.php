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
             <form action="{{ route('update.Prod_cat', $categorie->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
            <input type="hidden" name="id" value="{{ $categorie->id }}" style="display: none">
        <div>
            <input type="text" name="id" class="form-control" value="{{$categorie->id}}" style="display: none">
        </div>
         
         <div class="mb-3">
            <label for="libelle" class="form-label">LIBELLE</label>
            <input type="text" class="form-control" id="libelle" name="libelle" value="{{ $categorie->libelle }}" >
        </div>
        
        <div class="text-center">
           <button type="submit" class="btn btn-primary">Modifier</button>
        </div>
    </form>
        </div>
    </div>
    </div>
    
@endsection