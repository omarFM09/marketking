@extends('layouts.appadmin')

@section('content')
    <h1>Agregar Imagen</h1>
    <form action="{{ route('configuracion.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="title">Título:</label>
        <input type="text" name="title" required><br>

        <label for="description">Descripción:</label>
        <textarea name="description" required></textarea><br>

        <label for="summary">Resumen:</label>
        <textarea name="summary" required></textarea><br>

        <label for="category">Categoría:</label>
        <input type="text" name="category" required><br>

        <label for="image">Imagen:</label>
        <input type="file" name="image" required><br>

        <label for="imagemobile">Imagen Mobile:</label>
        <input type="file" name="imagemobile" ><br>

        <button type="submit">Guardar</button>
    </form>
@endsection
