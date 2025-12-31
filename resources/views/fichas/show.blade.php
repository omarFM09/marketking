@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Detalles de la Ficha</h1>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title"></h4>
            <p><strong>Ficha:</strong> {{ $ficha->name }}</p>
           
            <h3>Paquetes</h3>
            <!-- Botón para agregar una nueva sede -->
            <a href="{{ route('fichas.paquetes.create', $ficha) }}" class="btn btn-success mb-3">Agregar Paquete</a>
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
            <!-- Tabla de sedes -->
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ficha->paquetes as $paquete)
                    <tr>
                        <td>{{ $paquete->nombre }}</td>
                        <td>
                        <a href="{{ route('fichas.paquetes.show', [$ficha, $paquete]) }}" class="btn btn-info">
                                Ver
                            </a>
                            <!-- Botón para editar una sede -->
                            <a href="{{ route('fichas.paquetes.edit', [$ficha, $paquete]) }}" class="btn btn-warning">Editar</a>
                            
                            <!-- Formulario para eliminar una sede -->
                            <form action="{{ route('fichas.paquetes.destroy', [$ficha, $paquete]) }}" method="POST" style="display:inline;">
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
            <a href="{{ route('fichas.index') }}" class="btn btn-primary">Volver</a>
        </div>
    </div>
</div>
@endsection