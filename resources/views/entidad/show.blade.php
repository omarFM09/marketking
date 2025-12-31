@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Detalles de la Entidad</h1>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"></h4>
            <p><strong>Entidad:</strong> {{ $entidad->name }}</p>

            <h3>Sedes</h3>
            <!-- Botón para agregar una nueva sede -->
            <a href="{{ route('entidad.sedes.create', $entidad) }}" class="btn btn-success mb-3">Agregar Sede</a>
            
            <!-- Tabla de sedes -->
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entidad->sedes as $sede)
                    <tr>
                        <td>{{ $sede->name }}</td>
                        <td>{{ $sede->type }}</td>
                        <td>
                            <!-- Botón para editar una sede -->
                            <a href="{{ route('entidad.sedes.edit', [$entidad, $sede]) }}" class="btn btn-warning">Editar</a>
                            
                            <!-- Formulario para eliminar una sede -->
                            <form action="{{ route('entidad.sedes.destroy', [$entidad, $sede]) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Botón para volver al listado de entidades -->
            <a href="{{ route('entidad.index') }}" class="btn btn-primary">Volver</a>
        </div>
    </div>
</div>
@endsection