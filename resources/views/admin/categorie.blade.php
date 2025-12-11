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
  <section class="">
     <form action="{{ route('Add.produit_cat') }}" method="POST" enctype="multipart/form-data">
          @csrf
       <div class="mb-3">
            <label for="libelle" class="form-label">Libelle</label>
            <input type="text" class="form-control" name="libelle">
        </div>
          <button type="submit" class="btn btn-primary">Ajouter</button>
     </form>
  </section>

<section class="service_section layout_padding">
    <div class="container">
      <div class="titre">
        <h2> NOS  <span>CATEGORIES</span></h2>
      </div>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>LIBELLE</th>  
            <th>ACTION</th>         
          </tr>
        </thead>
        <tbody>
        @foreach($categories as $index => $produits)
          <tr>
            <td>{{ $produits->id }}</td>
            <td>{{ $produits->libelle }}</td>
            <td>
              <a href="/modifier_cat/{{ $produits->id }}" class="btn btn-success mod" style="margin-bottom: 5px;">MODIFIER</a></br>
              <a href="/sup_cat/{{ $produits->id }}" 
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
