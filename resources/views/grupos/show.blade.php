<!-- resources/views/grupos/show.blade.php -->
@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Detalles del Grupo: {{ $grupo->nombre }}</h1>

    <!-- Botón para volver al paquete -->
    <a href="{{ route('fichas.paquetes.show', [$ficha, $paquete]) }}" class="btn btn-secondary mb-3">Volver al Paquete</a>

    <!-- Sección de Productos del Grupo -->
    <div class="card">
        <div class="card-body">
            <h3>Productos del Grupo</h3>

            <!-- Botón para agregar productos al grupo -->
            <a href="{{ route('fichas.paquetes.grupos.productos.asignar.create', [$ficha, $paquete, $grupo]) }}" class="btn btn-success mb-3">
                Agregar Productos
            </a>

            <!-- Tabla de productos del grupo -->
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($grupo->productos as $producto)
                    <tr>
                        <td>{{ $producto->name }}</td>
                        <td>S/. {{ $producto->precio }}</td>
                        <td>
                            <!-- Botón para desasignar el producto del grupo -->
                            <form action="{{ route('fichas.paquetes.grupos.productos.asignar.destroy', [$ficha, $paquete, $grupo, $producto]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Desasignar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sección de Acciones del Grupo -->
    <div class="card mt-4">
        <div class="card-body">
            <h3>Acciones del Grupo</h3>

            <!-- Botón para editar el grupo -->
            <a href="{{ route('fichas.paquetes.grupos.edit', [$ficha, $paquete, $grupo]) }}" class="btn btn-warning">
                Editar Grupo
            </a>

            <!-- Formulario para eliminar el grupo -->
            <form action="{{ route('fichas.paquetes.grupos.destroy', [$ficha, $paquete, $grupo]) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar Grupo</button>
            </form>
        </div>
    </div>
</div>
@endsection
