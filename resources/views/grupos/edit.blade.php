<!-- resources/views/grupos/edit.blade.php -->
@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Editar Grupo: {{ $grupo->nombre }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('fichas.paquetes.grupos.update', [$ficha, $paquete, $grupo]) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="codigo">Código del Grupo</label>
                    <input type="text" name="codigo" id="codigo" class="form-control" value="{{ $grupo->codigo }}" required>
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre del Grupo</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $grupo->nombre }}" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción del Grupo</label>
                    <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ $grupo->descripcion }}" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio del Grupo</label>
                    <input type="number" name="precio" id="precio" class="form-control" step="0.01" min="0" value="{{ $grupo->precio }}" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('fichas.paquetes.show', [$ficha, $paquete]) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection