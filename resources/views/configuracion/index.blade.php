@extends('layouts.appadmin')

@section('content')
<h1>Configuración de Imágenes</h1>

<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCarrusel">
  Agregar Imagen al Carrusel
</button>
<div class="modal fade" id="modalCarrusel" tabindex="-1" aria-labelledby="modalCarruselLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCarruselLabel">Agregar Imagen al Carrusel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('configuracion.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <!-- Campo oculto para especificar la categoría 'carrusel' -->
          <input type="hidden" name="category" value="carrusel">
          <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control" name="title" required>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea class="form-control" name="description" required></textarea>
          </div>

          <div class="mb-3">
            <label for="summary" class="form-label">Resumen</label>
            <!-- Aplicamos el editor TinyMCE al campo de resumen -->
            <textarea class="form-control" name="summary" id="summary"></textarea>
          </div>
          <div class="mb-3">
            <label for="image" class="form-label">Imagen</label>
            <input type="file" class="form-control" name="image" required>
          </div>

          <div class="mb-3">
            <label for="imagemobile" class="form-label">Imagen Mobile</label>
            <input type="file" class="form-control" name="imagemobile" required>
          </div>

          <button type="submit" class="btn btn-success">Subir Imagen</button>
        </form>
      </div>
    </div>
  </div>
</div>
  <h3>Lista de Imágenes del Carrusel</h3>
  <table class="table">
    <thead>
      <tr>
        <th>Título</th>
        <th>Descripción</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($carouselImages as $image)
      <tr>
        <td>{{ $image->title }}</td>
        <td>{{ $image->description }}</td>
        <td>
          <a href="{{ route('configuracion.edit', $image->id) }}" class="btn btn-warning">Editar</a>
          <form action="{{ route('configuracion.destroy', $image->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

<!--
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalImportancia">
    Agregar Imagen Principales
</button> 
<div class="modal fade" id="modalImportancia" tabindex="-1" aria-labelledby="modalImportanciaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalImportanciaLabel">Agregar Imagenes Principales</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('configuracion.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="category" value="principales">
          <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control" name="title" required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea class="form-control" name="description" required></textarea>
          </div>
          <div class="mb-3">
            <label for="summary" class="form-label">Resumen</label>
            <textarea class="summaryp" name="summary" id="summary"></textarea>
          </div>
          <div class="mb-3">
            <label for="image" class="form-label">Imagen</label>
            <input type="file" class="form-control" name="image" required>
          </div>
          <button type="submit" class="btn btn-success">Subir Imagen</button>
        </form>
      </div>
    </div>
  </div>
</div> 

<h3>Lista de Imágenes Principales</h3>
<table class="table">
  <thead>
    <tr>
      <th>Título</th>
      <th>Descripción</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($principalImages as $image)
      <tr>
        <td>{{ $image->title }}</td>
        <td>{{ $image->description }}</td>
        <td>
          <a href="{{ route('configuracion.edit', $image->id) }}" class="btn btn-warning">Editar</a>
          <form action="{{ route('configuracion.destroy', $image->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
              <button type="submit" class="btn btn-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>


<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalDoctores">
  Agregar Imagen de Doctor
</button>
<div class="modal fade" id="modalDoctores" tabindex="-1" aria-labelledby="modalDoctoresLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDoctoresLabel">Agregar Imagen de Doctor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('configuracion.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
            <input type="hidden" name="category" value="doctores">
            <div class="mb-3">
              <label for="title" class="form-label">Título</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Descripción</label>
              <textarea class="form-control" name="description" required></textarea>
            </div>
            <div class="mb-3">
              <label for="summary" class="form-label">Resumen</label>
              <textarea class="form-control" name="summary" id="summary"></textarea>
            </div>
            <div class="mb-3">
              <label for="image" class="form-label">Imagen</label>
              <input type="file" class="form-control" name="image" required>
            </div>
            <button type="submit" class="btn btn-success">Subir Imagen</button>
        </form>
      </div>
    </div>
  </div>
</div>
<h3>Lista de Imágenes de Doctores</h3>
<table class="table">
  <thead>
    <tr>
      <th>Título</th>
      <th>Descripción</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($doctorImages as $image)
      <tr>
        <td>{{ $image->title }}</td>
        <td>{{ $image->description }}</td>
        <td>
          <a href="{{ route('configuracion.edit', $image->id) }}" class="btn btn-warning">Editar</a>
          <form action="{{ route('configuracion.destroy', $image->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
              <button type="submit" class="btn btn-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table> 

<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalBeneficios">
  Agregar Imagen de Beneficios
</button>
<div class="modal fade" id="modalBeneficios" tabindex="-1" aria-labelledby="modalBeneficiosLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalBeneficiosLabel">Agregar Imagen de Beneficios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('configuracion.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
            <input type="hidden" name="category" value="beneficios">
            <div class="mb-3">
              <label for="title" class="form-label">Título</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Descripción</label>
              <textarea class="form-control" name="description" required></textarea>
            </div>
            <div class="mb-3">
              <label for="summary" class="form-label">Resumen</label>
              <textarea class="form-control" name="summary" id="summary"></textarea>
            </div>
            <div class="mb-3">
              <label for="image" class="form-label">Imagen</label>
              <input type="file" class="form-control" name="image" required>
            </div>
            <button type="submit" class="btn btn-success">Subir Imagen</button>
        </form>
      </div>
    </div>
  </div>
</div>
<h3>Lista de Imágenes de Beneficios</h3>
<table class="table">
  <thead>
    <tr>
      <th>Título</th>
      <th>Descripción</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($BeneficioImages as $image)
      <tr>
        <td>{{ $image->title }}</td>
        <td>{{ $image->description }}</td>
        <td>
          <a href="{{ route('configuracion.edit', $image->id) }}" class="btn btn-warning">Editar</a>
          <form action="{{ route('configuracion.destroy', $image->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
              <button type="submit" class="btn btn-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>-->


<script>
  /*ClassicEditor
    .create(document.querySelector('.summary'))
    .catch(error => {
    console.error(error);
  });*/
  ClassicEditor
    .create(document.querySelector('.summaryp'))
    .catch(error => {
      console.error(error);
    });
</script>

@endsection
