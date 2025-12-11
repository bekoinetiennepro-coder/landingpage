@extends('layouts.template')

@section('content')
    
  {{-- DEBUT DE LA SECTION 1 --}}
    <section class="section1 container">
        <div class="row ">
            <div class="col-lg-9">
                <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($accueil as $key => $item)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <img src="/storage/accueil/{{ basename($item->image) }}" 
                                    class="d-block w-100 princ" 
                                    alt="{{ $item->accueil }}">
                                {{-- <div class=" text1">
                                    <h2 class="animated-text">{{ $item->description }}</h2>
                                </div> --}}
                            </div>
                        @endforeach
                    </div>

                    <!-- Boutons précédent et suivant -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Précédent</span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Suivant</span>
                    </button>
                </div>

            </div>
        </div>
        
    </section>
<br>
<br>
<section class="category-bar container mb-4">
    <h2 class=" mb-4" style="color:#222d5a; font-weight: bold;">NOS CATEGORIES</h2>

    <span class="category-btn active" data-filter="all">TOUTES LES CATS</span>

    @foreach($categories as $categorie)
        <span class="category-btn" data-filter="cat-{{ $categorie->id }}">
            {{ $categorie->libelle }}
        </span>
    @endforeach

</section>


<section class="container mt-5">

    @foreach($categories as $categorie)

        <div class="category-section" data-category="cat-{{ $categorie->id }}">

            <h3 class="text-center mt-6" style="color:#222d5a; font-weight: bold;">
                {{ $categorie->libelle }}
            </h3>

            <div class="row mt-3">

                @forelse($categorie->produits as $produit)
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-4 product-item ">
                        <div class="card shadow-sm " style="border-radius: 10px;">

                            <img src="{{ asset('storage/' . $produit->image) }}" 
                                class="card-img-top"
                                style="height: 200px; border-radius: 10px 10px 0 0;">

                            <div class="card-body">
                                <h5 class="card-title">{{ $produit->Libelle }}</h5>
                                <p class="card-text">

                                    @if($produit->prix_promo)
                                        Prix :
                                        <span style="text-decoration: line-through; color: gray;">
                                            {{ $produit->prix }} FCFA
                                        </span><br>

                                        Promo :
                                        <span style="color:green; font-weight:bold;">
                                            {{ $produit->prix_promo }} FCFA
                                        </span>

                                    @else
                                        Prix :
                                        <span style="color:brown; font-weight:bold;">
                                            {{ $produit->prix }} FCFA
                                        </span>
                                    @endif

                                </p>


                                <a href="#" class="btn btn-primary w-100">Voir Détails</a>
                            </div>
                        </div>
                    </div>

                @empty
                    <p>Aucun produit dans cette catégorie.</p>
                @endforelse

            </div>

        </div>

    @endforeach
</section>

<style>
.category-bar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: white;
    padding: 10px 0;
    border-bottom: 2px solid #eee;
    overflow-x: auto;
    white-space: nowrap;
}

.category-btn {
    display: inline-block;
    margin: 5px;
    padding: 8px 18px;
    border-radius: 30px;
    background: #f5f5f5;
    border: 1px solid #ddd;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

.category-btn.active {
    background: #DA6E00;
    color: white;
    border-color: #DA6E00;
}

.category-section {
    transition: 0.4s ease;
}
/* 
###################### */

</style>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function() {

    $(".category-btn").click(function() {

        $(".category-btn").removeClass("active");
        $(this).addClass("active");

        let filter = $(this).data("filter");

        if (filter === "all") {
            $(".category-section").show();
        } else {
            $(".category-section").hide();
            $('[data-category="' + filter + '"]').show();
        }
    });
     
});

</script>

@endsection