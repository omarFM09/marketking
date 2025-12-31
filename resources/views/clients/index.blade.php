<!-- resources/views/clients/index.blade.php -->
@extends('layouts.appadmin')

@section('content')
<div class="container">
    <h1>Lista de Clientes</h1>
    
    @include('partials.alert')
    
    <div class="mb-3">
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            Nuevo Cliente
        </a>
    </div>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalRegistroAsistencia">
        <i class="fas fa-calendar-check"></i> Registrar Asistencia
    </button>


    <div class="modal fade" id="modalRegistroAsistencia" tabindex="-1">
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
    <div id="toastAsistencia" class="toast align-items-center text-white" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registro Rápido de Asistencia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formRegistroAsistencia">
                    @csrf
                    <div class="mb-3">
                        <label for="dni" class="form-label">DNI del Cliente</label>
                        <input type="text" class="form-control" id="dni" name="dni" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="registrarAsistencia()">Registrar</button>
            </div>
        </div>
    </div>
</div>
<!-- Notificación Toast (para mensajes) -->



    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Usu Reg/Act</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->user->name ?? 'Sin registrar' }}</td>
                    <td>
                        @if($client->is_active)
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-info">
                            Ver
                        </a>
                      @if(auth()->user()->hasRole('administrador'))
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning">
                            Editar
                        </a>
                      @endif
                      <button class="btn btn-sm btn-info" onclick="mostrarAsistencia('{{ $client->dni }}')">
                            Ver Asistencia
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{ $clients->links() }}
</div>
<div class="modal fade" id="modalAsistencia">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asistencia del mes</h5>
            </div>
            <div class="modal-body">
                <table class="table">
                    <thead><tr><th>Fecha</th></tr></thead>
                    <tbody id="tablaAsistencia"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>


@endsection