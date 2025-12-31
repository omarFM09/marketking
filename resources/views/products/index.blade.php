@extends('layouts.appadmin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Gestión de Productos y Finanzas</h1>
        </div>
        <div class="col-md-6 text-end">
          @if(auth()->user()->hasRole('administrador'))
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newProductModal">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </button>
          @endif
        </div>
    </div>

    <div class="row">
        <!-- Panel de Movimientos -->
        <div class="col-md-4 mb-4">
        @if($errors->any())
<div class="alert alert-danger">
    <h5>Errores de validación:</h5>
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Registrar Movimiento</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('movements.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de Movimiento</label>
                            <select class="form-select" name="type" id="movementType" onchange="myChange()" required>
                                <option value="">Seleccionar...</option>
                                <option value="purchase">Compra</option>
                                <option value="sale">Venta</option>
                                <option value="income">Ingreso</option>
                                <option value="expense">Gasto</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="productField" style="display: none;">
                            <label class="form-label">Producto</label>
                            <select class="form-select" name="product_id">
                                <option value="">Seleccionar producto</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3" id="descriptionField" style="display: none;">
                            <label class="form-label">Descripción</label>
                            <input type="text" class="form-control" name="description">
                        </div>
                        <div class="mb-3" id="TypePaymentField" >
                            <label class="form-label">Tipo de Pago</label>
                            <select name="payment_type" class="form-control">
                                <option value="efectivo">Efectivo</option>
                                <option value="yape">Yape</option>
                            </select>
                        </div>
                        
                        <div class="row mb-3" id="quantityPriceFields" style="display: none;">
                            <div class="col-md-6">
                                <label class="form-label">Cantidad</label>
                                <input type="number" class="form-control" name="quantity" min="1" value="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Precio Total</label>
                                <input type="text" class="form-control" name="total" id="totalPriceInput"  required>
                            </div>
                        </div>
                        
                    
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save"></i> Registrar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Resumen Financiero -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Resumen Financiero</h5>
                </div>
                <div class="card-body">
                    @php
                        $purchases = \App\Movement::where('type', 'purchase')->sum('total');
                        $sales = \App\Movement::where('type', 'sale')->sum('total');
                        $incomes = \App\Movement::where('type', 'income')->sum('total');
                        $expenses = \App\Movement::where('type', 'expense')->sum('total');
                        
                        $totalIncome = $sales + $incomes;
                        $totalExpense = $purchases + $expenses;
                        $balance = $totalIncome - $totalExpense;
                    @endphp
                    
                    <div class="mb-3">
                        <h6>Ingresos por Ventas: <span class="float-end">{{ number_format($sales, 2) }}</span></h6>
                        <h6>Otros Ingresos: <span class="float-end">{{ number_format($incomes, 2) }}</span></h6>
                        <hr>
                        <h5>Total Ingresos: <span class="float-end">{{ number_format($totalIncome, 2) }}</span></h5>
                    </div>
                    
                    <div class="mb-3">
                        <h6>Compras: <span class="float-end">{{ number_format($purchases, 2) }}</span></h6>
                        <h6>Gastos: <span class="float-end">{{ number_format($expenses, 2) }}</span></h6>
                        <hr>
                        <h5>Total Egresos: <span class="float-end">{{ number_format($totalExpense, 2) }}</span></h5>
                    </div>
                    
                    <div class="alert {{ $balance >= 0 ? 'alert-success' : 'alert-danger' }}">
                        <h4 class="text-center">Balance: {{ number_format($balance, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventario -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Inventario</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($products as $product)
<tr>
    <td>{{ $product->name }}</td>
    <td>{{ $product->stock }}</td> <!-- Aquí se llama al accesor getStockAttribute -->
</tr>
@endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial de Movimientos -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Historial de Movimientos</h5>
        </div>
   
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Tipo Pago</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>P. Unitario</th>
                            <th>Total</th>
                            @if(auth()->user()->hasRole('administrador'))
                            <th>Usu Reg/Act</th>
                            <th>Acciones</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movements as $movement) <!-- Cambiado a $movements -->
                        <tr>
                            <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($movement->type == 'purchase')
                                    <span class="badge bg-primary">Compra</span>
                                @elseif($movement->type == 'sale')
                                    <span class="badge bg-success">Venta</span>
                                @elseif($movement->type == 'income')
                                    <span class="badge bg-info">Ingreso</span>
                                @else
                                    <span class="badge bg-danger">Gasto</span>
                                @endif
                            </td>
                            <td>{{ $movement->payment_type }}</td>
                            <td>{{ $movement->description }}</td>
                            <td>{{ $movement->quantity }}</td>
                            <td>{{ number_format($movement->unit_price, 2) }}</td>
                            <td>{{ number_format($movement->total, 2) }}</td>
                            @if(auth()->user()->hasRole('administrador'))
                            <td>{{ $movement->user->name ?? 'Sin registrar' }}</td>
                            <td>
                                <a href="{{ route('movements.edit', $movement) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Paso 3: Agregar esto para la paginación -->
            <div class="d-flex justify-content-center mt-3">
                {{ $movements->links() }}
            </div>
        s</div>

    </div>
</div>

<!-- Modal para nuevo producto -->
<div class="modal fade" id="newProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" name="name" required>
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

@push('scripts')
<script>
  
</script>
@endpush
@endsection