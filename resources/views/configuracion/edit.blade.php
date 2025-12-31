@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Editar Imagen del Carrusel</h1>

    <!-- Formulario para editar imagen del carrusel -->
    <form action="{{ route('configuracion.update', $image->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control" name="title" value="{{ $image->title }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea class="form-control" name="description" required>{{ $image->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Resumen</label>
            <textarea class="summary" name="summary" id="summary" >{{ $image->summary }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Imagen</label>
            <input type="file" class="form-control" name="image">
            <!-- Mostrar la imagen actual si existe -->
            @if ($image->image_path)
                <img src="{{ asset('/'.$image->image_path) }}" alt="Imagen actual" class="mt-3" style="max-width: 200px;">
            @endif
        </div>

        <div class="mb-3">
            <label for="imagemobile" class="form-label">Imagen Mobile</label>
            <input type="file" class="form-control" name="imagemobile">
            <!-- Mostrar la imagen actual si existe -->
            @if ($image->image_path_mobile)
                <img src="{{ asset('/'.$image->image_path_mobile) }}" alt="Imagen actual" class="mt-3" style="max-width: 200px;">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </form>
</div>
<script>
    ClassicEditor
        .create(document.querySelector('.summary'))
        .catch(error => {
            console.error(error);
        });
  
</script>
@endsection
