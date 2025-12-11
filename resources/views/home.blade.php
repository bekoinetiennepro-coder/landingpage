@extends('layouts.template')

@section('content')

{{-- ===========================
      SECTION SLIDER ACCUEIL
=========================== --}}
<section class="section1 container">
    <div class="row">
        <div class="col-lg-9">
            <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach ($accueil as $key => $item)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="/storage/accueil/{{ basename($item->image) }}"
                                 class="d-block w-100 princ"
                                 alt="{{ $item->accueil }}">
                        </div>
                    @endforeach
                </div>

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

{{-- ===========================
        BARRE DES CATEGORIES
=========================== --}}
<section class="category-bar container mb-4">
    <h2 class="mb-4" style="color:#222d5a; font-weight: bold;">NOS CATEGORIES</h2>

    <span class="category-btn active" data-filter="all">TOUTES LES CATS</span>

    @foreach($categories as $categorie)
        <span class="category-btn" data-filter="cat-{{ $categorie->id }}">
            {{ $categorie->libelle }}
        </span>
    @endforeach
</section>

{{-- ===========================
        LISTE DES CATEGORIES
=========================== --}}
<section class="container mt-3">

    @foreach($categories as $categorie)

        <div class="category-section" data-category="cat-{{ $categorie->id }}">

            <div class="row" style="background-color: #222d5a; border-radius: 10px;">
                <div class="col-lg-11 col-12">
                    <h3 class="mt-1 titrecate" style="color:#ffffff; font-weight: bold;">
                        {{ $categorie->libelle }}
                    </h3>
                </div>

                <div class="col-lg-1 col-12 text-end mb-7">
                    <a href="{{ route('categorie.produits', $categorie->id) }}"
                       style="text-decoration: none; color:#ffffff; font-weight: bold;">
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
                    @php
                        $prix = floatval($produit->prix);
                        $promo = floatval($produit->prix_promo);
                        $reduction = ($promo > 0) ? round((($prix - $promo) / $prix) * 100) : 0;
                    @endphp

                    <div class="item">
                        <div class="card shadow-sm mb-4 product-card" style="border-radius: 10px; position:relative;">

                            {{-- BADGE REDUCTION --}}
                            @if($produit->prix_promo)
                                <div class="reduc-badge"> -{{ $reduction }}% </div>
                            @endif

                            <img src="{{ asset('storage/' . $produit->image) }}"
                                 class="card-img-top img-hover"
                                 style="height: 200px; border-radius: 10px 10px 0 0;">

                            <div class="card-body">
                                <h5 class="card-title">{{ $produit->Libelle }}</h5>

                                {{-- PRIX --}}
                                <p class="card-text">
                                    @if($produit->prix_promo)
                                        <span style="text-decoration: line-through; color: gray;">
                                            {{ number_format($prix, 0, ',', ' ') }} FCFA
                                        </span><br>
                                        <span style="color:black; font-weight:bold;">
                                            {{ number_format($promo, 0, ',', ' ') }} FCFA
                                        </span>
                                    @else
                                        <span style="color:#DA6E00; font-weight:bold;">
                                            {{ number_format($prix, 0, ',', ' ') }} FCFA
                                        </span>
                                    @endif
                                </p>

                                <a href="#" class="btn w-100" style="background-color:#DA6E00; color:#ffffff">Ajouter</a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    @endforeach

</section>

{{-- ===========================
           CSS
=========================== --}}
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

.nav-btn {
    background-color: #DA6E00;
    color: white;
    border: none;
    padding: 8px 15px;
    font-size: 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.nav-btn:hover {
    background-color: #DA6E00;
}

/* --- Effet zoom --- */
.product-card {
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card img {
    transition: transform 0.4s ease;
}

.product-card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.product-card:hover img {
    transform: scale(1.15);
}

/* --- Badge réduction --- */
.reduc-badge {
    position: relative;
    top: 10px;
    left: 10px;
    background: #222d5a;
    color: white;
    padding: 5px 12px;
    font-weight: bold;
    border-radius: 5px;
    font-size: 14px;
    z-index: 10;
    width: 65px;
}
.titrecate{
    font-size: 15px;
    text-transform: capitalize;
}   


</style>

{{-- ===========================
           JS
=========================== --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function() {

    // Filtre categories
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

    // Initialisation des carousels
    @foreach($categories as $categorie)
        let c{{ $categorie->id }} = $("#carousel-{{ $categorie->id }}").owlCarousel({
            loop:true,
            margin:15,
            nav:false,
            dots:false,
            responsive:{
                0:{ items:1 },
                400:{ items:2 },
                600:{ items:3 },
                1000:{ items:5 }
            }
        });

        $(".owl-prev-{{ $categorie->id }}").click(function(){
            c{{ $categorie->id }}.trigger('prev.owl.carousel');
        });

        $(".owl-next-{{ $categorie->id }}").click(function(){
            c{{ $categorie->id }}.trigger('next.owl.carousel');
        });
    @endforeach

});
</script>

@endsection
