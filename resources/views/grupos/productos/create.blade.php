<!-- resources/views/grupos/productos/create.blade.php -->
@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Asignar Productos al Grupo: {{ $grupo->nombre }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('fichas.paquetes.grupos.productos.asignar.store', [$ficha, $paquete, $grupo]) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="productos">Seleccionar Productos</label>
                    <select name="productos[]" id="productos" class="form-control" multiple required>
                        @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">{{ $producto->name }} - S/. {{ $producto->precio }}</option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Mantén presionada la tecla Ctrl (Windows) o Command (Mac) para seleccionar múltiples productos.</small>
                </div>
                <button type="submit" class="btn btn-success">Asignar Productos</button>
                <a href="{{ route('fichas.paquetes.grupos.show', [$ficha, $paquete, $grupo]) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection