@extends('layouts.template')

@section('content')

<div class="container mt-5">

    <h2>{{ $categorie->libelle }}</h2>
    <hr>

    <div class="row" style="background-color: red">
        @forelse($categorie->produits as $produit)
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                <div class="card">

                    <img src="{{ asset('storage/' . $produit->image) }}"
                         class="card-img-top"
                         style="height:200px">

                    <div class="card-body">
                        <h5 class="card-title">{{ $produit->Libelle }}</h5>

                        @if($produit->prix_promo)
                            <span style="text-decoration: line-through; color:gray">
                                {{ $produit->prix }} FCFA
                            </span><br>
                            <span style="color:green; font-weight:bold;">
                                {{ $produit->prix_promo }} FCFA
                            </span>
                        @else
                            <span style="color:brown; font-weight:bold;">
                                {{ $produit->prix }} FCFA
                            </span>
                        @endif
                    </div>

                </div>
            </div>
        @empty
            <p>Aucun produit.</p>
        @endforelse
    </div>

</div>

@endsection
