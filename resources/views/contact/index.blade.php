@extends('layouts.appadmin')

@section('content')

@if(session('success'))
    <div class="alert alert-success" id="successMessage">
        {{ session('success') }}
    </div>
@endif

    <div class="container">
        <h1>Mensajes de Contacto</h1>

        @if($messages->isEmpty())
            <p>No hay mensajes de contacto.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Veterinaria</th>
                        <th>Celular</th>
                        <th>Fecha</th>
                        <th>Distrito</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->phone }}</td>
                            <td>{{ $message->message }}</td>
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <!-- Botón de Mostrar -->
                                <!-- <a href="{{ route('contact.show', $message->id) }}" class="btn btn-info btn-sm">
                                    Ver
                                </a> -->

                                <!-- Formulario para Eliminar -->
                                <form action="{{ route('contact.destroy', $message->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este mensaje?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
