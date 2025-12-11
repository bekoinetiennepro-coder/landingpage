@extends('layouts.template')

@section('content')

{{-- DEBUT SECTION 1 --}}
<section class="section1 container">
    <div class="row">
        <div class="col-lg-9">
            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($accueil as $key => $item)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="/storage/accueil/{{ basename($item->image) }}" 
                                 class="d-block  princ" 
                                 alt="{{ $item->accueil }}">
                        </div>
                    @endforeach
                </div>

                <!-- Boutons du slider principal -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </div>
</section>

<br><br>

{{-- BARRE DES CATEGORIES --}}
<section class="category-bar container mb-4">
    <h2 class="mb-4" style="color:#222d5a; font-weight: bold;">NOS CATEGORIES</h2>

    <span class="category-btn active" data-filter="all">TOUTES LES CATS</span>

    @foreach($categories as $categorie)
        <span class="category-btn" data-filter="cat-{{ $categorie->id }}">
            {{ $categorie->libelle }}
        </span>
    @endforeach
</section>

{{-- CONTENU DES CATEGORIES --}}
<section class="container mt-3">

    @foreach($categories as $categorie)

        <div class="category-section" data-category="cat-{{ $categorie->id }}">

            <div class="row" style="background-color: #DA6E00;border-radius: 10px;">
                <div class="col-lg-11">
                    <h3 class="mt-3" style="color:#222d5a; font-weight: bold;">
                        {{ $categorie->libelle }}
                    </h3>
                </div>

                <div class="col-lg-1 text-end mt-3">
                    <a href="{{ route('categorie.produits', $categorie->id) }}"
                       style="text-decoration: none; color:#ffffff;font-weight: bold;">
                       Voir plus
                    </a>
                </div>
            </div>

            {{-- FLÈCHES CUSTOM --}}
            <div class="carousel-nav mt-2">
                <button class="owl-prev-{{ $categorie->id }} nav-btn">←</button>
                <button class="owl-next-{{ $categorie->id }} nav-btn">→</button>
            </div>

            {{-- CAROUSEL PRODUITS --}}
            <div class="owl-carousel owl-theme mt-4" id="carousel-{{ $categorie->id }}">

                @foreach($categorie->produits as $produit)
                    <div class="item">
                        <div class="card shadow-sm mb-4 product-card" style="border-radius: 10px;">

                            <img src="{{ asset('storage/' . $produit->image) }}"
                                 class="card-img-top"
                                 style="height: 200px; border-radius: 10px 10px 0 0;">

                            <div class="card-body">
                                <h5 class="card-title">{{ $produit->Libelle }}</h5>

                                <p class="card-text">
                                    @if($produit->prix_promo)
                                        <span style="text-decoration: line-through; color: gray;">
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
                                </p>

                                <a href="#" class="btn btn-primary w-100">Voir détails</a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    @endforeach

</section>


{{-- CSS --}}
<style>

</style>


{{-- JS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function() {

    // Filtre catégories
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

    // INITIALISATION DES CAROUSELS
    @foreach($categories as $categorie)
        let carousel{{ $categorie->id }} = $("#carousel-{{ $categorie->id }}").owlCarousel({
            loop: true,
            margin: 15,
            nav: false,
            dots: false,
            responsive: {
                0: { items: 1 },
                600: { items: 2 },
                1000: { items: 5 }
            }
        });

        // Flèches custom
        $(".owl-prev-{{ $categorie->id }}").click(function(){
            carousel{{ $categorie->id }}.trigger('prev.owl.carousel');
        });

        $(".owl-next-{{ $categorie->id }}").click(function(){
            carousel{{ $categorie->id }}.trigger('next.owl.carousel');
        });
    @endforeach

});
</script>

@endsection
