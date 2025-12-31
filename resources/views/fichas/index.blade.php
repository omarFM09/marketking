@extends('layouts.appadmin')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <h1>Lista de Fichas</h1>
    <a href="{{ route('fichas.create') }}" class="btn btn-primary mb-3">Crear Usuario</a>
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($fichas as $ficha)
            <tr>
                <td>{{ $ficha->name }}</td>
                <td>
                    <a href="{{ route('fichas.show', $ficha->id) }}" class="btn btn-info">Ver</a>
                    <a href="{{ route('fichas.edit', $ficha->id) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('fichas.destroy', $ficha->id) }}" method="POST" style="display:inline;">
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