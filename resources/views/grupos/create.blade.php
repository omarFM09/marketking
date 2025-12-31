<!-- resources/views/grupos/create.blade.php -->
@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Crear Grupo en el Paquete: {{ $paquete->nombre }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('fichas.paquetes.grupos.store', [$ficha, $paquete]) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nombre">Nombre del Grupo</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="codigo">Código del Grupo</label>
                    <input type="text" name="codigo" id="codigo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción del Grupo</label>
                    <input type="text" name="descripcion" id="descripcion" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="precio">Precio del Grupo</label>
                    <input type="number" name="precio" id="precio" class="form-control" step="0.01" min="0"  required>
                </div>
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('fichas.paquetes.show', [$ficha, $paquete]) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection