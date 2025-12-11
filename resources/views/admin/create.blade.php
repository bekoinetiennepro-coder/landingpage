@extends('admin.layaouts.temp')

@section('content')

    <section>
        <div class="row">
            <div class="col-12 col-md-6">
                <img src="asset{{ 'images/logo1.png' }}" alt="">
            </div>
            <div class="col-12 col-md-6">
                <form action="{{ route('Add_produit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="image" class="form-label">Image Produit</label>
                        {{-- <input class="form-control" type="file" id="formFileMultiple" multiple> --}}
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" >

                    </div>
                    <div class="mb-3">
                        <label for="Libelle" class="form-label">Libelle</label>
                        <input type="text" class="form-control" name="Libelle">
                    </div>
                    <div class="mb-3">
                        <label for="prix" class="form-label">PRIX</label>
                        <input type="text" class="form-control" name="prix">
                    </div>
                    <div class="mb-3">
                        <label for="prix_promo" class="form-label">PRIX PROMOTIONNEL</label>
                        <input type="text" class="form-control" name="prix_promo">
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
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </section>
    
@endsection