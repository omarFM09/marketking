<!-- resources/views/clients/show.blade.php -->
@extends('layouts.appadmin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalles del Cliente</h1>
        @if(auth()->user()->hasRole('administrador'))
        <div>
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">Editar</a>
        </div>
        @endif
    </div>
    
    @include('partials.alert')
    
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Información Personal</h5>
                    <p><strong>Nombre:</strong> {{ $client->name }}</p>
                    <p><strong>Email:</strong> {{ $client->email ?? 'N/A' }}</p>
                    <p><strong>DNI:</strong> {{ $client->dni ?? 'N/A' }}</p>
                    <p><strong>Teléfono:</strong> {{ $client->phone }}</p>
                    <p><strong>Fecha Nacimiento:</strong> {{ $client->birthdate->format('d/m/Y') }}</p>
                    <p><strong>Edad:</strong> {{ $client->birthdate->age }} años</p>
                    <p><strong>Próximo cumpleaños:</strong> 
                        @if($client->upcoming_birthday)
                            <span class="badge bg-warning">Próximamente ({{ $client->birthdate->format('d M') }})</span>
                        @else
                            {{ $client->birthdate->format('d M') }}
                        @endif
                    </p>
                </div>
                <div class="col-md-6">
                    <h5>Estado Actual</h5>
                    <p>
                        <strong>Membresía:</strong> 
                        @if($client->is_active)
                            <span class="badge bg-success">Activa</span>
                            (Vence en {{ $client->current_membership->days_remaining }} días)
                        @else
                            <span class="badge bg-secondary">Inactiva</span>
                        @endif
                    </p>
                    <p><strong>Notas:</strong> {{ $client->notes ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Membresías</h5>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newMembershipModal">
                Nueva Membresía
            </button>
        </div>
        <div class="card-body">
            @if($memberships->isEmpty())
                <p class="text-muted">No hay membresías registradas</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Días restantes</th>
                                <th>Precio</th>
                                <th>Medio de Pago</th>
                                <th>Usu Reg/Act</th>
                                <th>Estado</th>
                                @if(auth()->user()->hasRole('administrador'))
                                  <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memberships as $membership)
                            <tr>
                                <td>{{ $membership->start_date->format('d/m/Y') }}</td>
                                <td>{{ $membership->end_date->format('d/m/Y') }}</td>
                                <td>
                                    @php
                                        $days = now()->diffInDays($membership->end_date, false);
                                    @endphp
                                    {{ $days < 0 ? '-' : $days }} {{ $days >= 0 ? 'días' : '' }}
                                </td>
                                <td>{{ number_format($membership->price, 2) }}</td>
                                <td>{{ $membership->payment_type }}</td>
                                <td>{{ $membership->user->name ?? 'Usuario desconocido' }}</td>
                                <td>
                                    @if($membership->status === 'active')
                                        <span class="badge bg-success">Activa</span>
                                    @elseif($membership->status === 'pending')
                                        <span class="badge bg-info">Pendiente</span>
                                    @else
                                        <span class="badge bg-secondary">Inactiva</span>
                                    @endif
                                </td>
                                @if(auth()->user()->hasRole('administrador'))
                                <td>

                                    <button class="btn btn-sm btn-warning me-1 edit-membership" 
                                            data-membership-id="{{ $membership->id }}"
                                            data-start-date="{{ $membership->start_date->format('Y-m-d') }}"
                                            data-end-date="{{ $membership->end_date->format('Y-m-d') }}"
                                            data-price="{{ $membership->price }}"
                                            data-payment-type="{{ $membership->payment_type }}"
                                            data-notes="{{ $membership->notes ?? '' }}">
                                        Editar
                                    </button>

                                    <form action="{{ route('memberships.destroy', $membership) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta membresía?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>


<!-- Modal para nueva membresía -->
<div class="modal fade" id="newMembershipModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('clients.memberships.store', $client) }}" method="POST">
                
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nueva Membresía</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required 
                               value="{{ old('start_date', now()->format('Y-m-d')) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="end_date" class="form-label">Fecha Fin</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required 
                               value="{{ old('end_date', now()->addMonth()->format('Y-m-d')) }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="paymentType" class="form-label">Tipo de Pago</label>
                        <select name="payment_type" id="paymentType" class="form-control" required>
                            <option value="efectivo">Efectivo</option>
                            <option value="yape">Yape</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal para editar membresía -->
<div class="modal fade" id="editMembershipModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editMembershipForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar Membresía</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_start_date" class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control" id="edit_start_date" name="start_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_end_date" class="form-label">Fecha Fin</label>
                        <input type="date" class="form-control" id="edit_end_date" name="end_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_price" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="edit_price" name="price" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_payment_type" class="form-label">Tipo de Pago</label>
                        <select name="payment_type" id="edit_payment_type" class="form-control" required>
                            <option value="efectivo">Efectivo</option>
                            <option value="yape">Yape</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_notes" class="form-label">Notas</label>
                        <textarea class="form-control" id="edit_notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection