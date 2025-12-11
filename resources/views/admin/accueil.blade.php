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
     <form action="{{ route('add_ac') }}" method="POST" enctype="multipart/form-data">
          @csrf
        <div class="mb-3">
            <label for="image" class="form-label">Image Produit</label>
            {{-- <input class="form-control" type="file" id="formFileMultiple" multiple> --}}
            <input type="file" class="form-control" id="image" name="image" accept="image/*" >

        </div>
       <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" name="description">
        </div>
          <button type="submit" class="btn btn-primary">Ajouter</button>
     </form>
  </section>

<section class="service_section layout_padding">
    <div class="container">
      <div class="titre">
        <h2> NOS  <span>SLIDES</span></h2>
      </div>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>IMAGE</th>
            <th>DESCRIPTION</th>  
            <th>Date de créattion</th>  
            <th>ACTION</th>       
          </tr>
        </thead>
        <tbody>
        @foreach($accueil as $index => $accueils)
          <tr>
            <td>{{ $accueils->id }}</td>
             <td><img src="/storage/accueil/{{ basename($accueils->image) }}" style="max-width: 100px; height: 80px; "></td>
            <td>{{ $accueils->description }}</td>
            <td>{{$accueils->created_at}}</td>
            <td>
              <a href="/mdoif/acc/{{ $accueils->id }}" class="btn btn-success mod" style="margin-bottom: 5px;">MODIFIER</a></br>
              <a href="/delete_acc/{{ $accueils->id }}" 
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
