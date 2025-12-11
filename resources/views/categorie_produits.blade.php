@extends('layouts.template')

@section('content')

<div class="container mt-5">

    <h2>{{ $categorie->libelle }}</h2>
    <hr>

    <div class="row" style="background-color:#DA6E00 ">
        @forelse($categorie->produits as $produit)
                @php
                        $prix = floatval($produit->prix);
                        $promo = floatval($produit->prix_promo);
                        $reduction = ($promo > 0) ? round((($prix - $promo) / $prix) * 100) : 0;
                    @endphp
            <div class="col-lg-2 col-md-4 col-sm-6 mb-4 mt-3">
                <div class="card product-card">
                    {{-- BADGE REDUCTION --}}
                            @if($produit->prix_promo)
                                <div class="reduc-badge" style="background-color: #DA6E00"> -{{ $reduction }}% </div>
                            @endif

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
                        <a href="#" class="btn w-100" style="background-color:#222d5a; color:#ffffff">Ajouter</a>

                    </div>

                </div>
            </div>
        @empty
            <p>Aucun produit.</p>
        @endforelse
    </div>

</div>

@endsection
