@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Lista de Usuarios</h1>
    <a href="{{ route('entidad.create') }}" class="btn btn-primary mb-3">Crear Usuario</a>
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entidades as $entidad)
            <tr>
                <td>{{ $entidad->name }}</td>
                <td>
                    <a href="{{ route('entidad.show', $entidad->id) }}" class="btn btn-info">Ver</a>
                    <a href="{{ route('entidad.edit', $entidad->id) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('entidad.destroy', $entidad->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection