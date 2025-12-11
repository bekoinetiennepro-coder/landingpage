@extends('admin.layaouts.temp')

@section('content')
    <style>
    
    .secttion-1 .titre-service h1{
       align-items: center;
       margin-left: 20px
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    th, td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
        font-weight: bold;
    }
    .btn-container {
        display: flex;
        justify-content: center; /* Center align the buttons */
    }
  </style>

<section class="secttion-1">
    <div class="btn-container">
    <a href="/createProd" class="btn btn-success mod" style="margin: 5px;">Ajouter un Produit</a></br>
    </div>
</section>

<section class="service_section layout_padding">
    <div class="container">
      <div class="titre">
        <h2> NOS  <span>PRODUITS</span></h2>
      </div>
      <table>
        <thead>
          <tr>
            <th>LIBELLE</th>
            <th>IMAGE</th>
            <th>PRIX</th>
            <th>PRIX PROMO</th>
            <th>CATEGORIE</th>
            <th>Actions</th>          
          </tr>
        </thead>
        <tbody>
        @foreach($produit as $index => $produits)
          <tr>
            <td>{{ $produits->Libelle }}</td>
            <td><img src="/storage/produit/{{ basename($produits->image) }}" style="max-width: 100px; height: 80px; "></td>
            <td>{{ $produits->prix }}</td>
            <td>{{ $produits->prix_promo }}</td>
            <td>{{ $produits->categorie->libelle ?? 'Aucune catégorie' }}</td>

            
            <td>
              <a href="/modifier/{{ $produits->id }}" class="btn btn-success mod" style="margin-bottom: 5px;">MODIFIER</a></br>
              <a href="/sup/{{ $produits->id }}" 
                class="btn btn-danger" 
                onclick="return confirm('⚠️ Voulez-vous vraiment supprimer cette activité ?');">
                SUPPRIMER
              </a>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
</section>

</body>
</html>

      </table>
    </div>
</section>

</body>
@endsection
