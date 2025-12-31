@extends('layouts.appadmin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Editar Movimiento</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('movements.update', $movement) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de Movimiento</label>
                            <select class="form-select" name="type" id="movementType" required>
                                <option value="purchase" {{ $movement->type == 'purchase' ? 'selected' : '' }}>Compra</option>
                                <option value="sale" {{ $movement->type == 'sale' ? 'selected' : '' }}>Venta</option>
                                <option value="income" {{ $movement->type == 'income' ? 'selected' : '' }}>Ingreso</option>
                                <option value="expense" {{ $movement->type == 'expense' ? 'selected' : '' }}>Gasto</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="productField" style="{{ in_array($movement->type, ['purchase', 'sale']) ? '' : 'display: none;' }}">
                            <label class="form-label">Producto</label>
                            <select class="form-select" name="product_id">
                                <option value="">Seleccionar producto</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ $movement->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3" id="descriptionField" style="{{ in_array($movement->type, ['income', 'expense']) ? '' : 'display: none;' }}">
                            <label class="form-label">Descripción</label>
                            <input type="text" class="form-control" name="description" value="{{ $movement->description }}">
                        </div>
                        
                        <div class="row mb-3" id="quantityPriceFields" style="{{ in_array($movement->type, ['purchase', 'sale']) ? '' : 'display: none;' }}">
                            <div class="col-md-6">
                                <label class="form-label">Cantidad</label>
                                <input type="number" class="form-control" name="quantity" min="1" value="{{ $movement->quantity }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Precio Total</label>
                                <input type="text"  class="form-control" name="total" value="{{ $movement->total }}" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Actualizar Movimiento
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// El mismo script de toggleFields que usas en el create
document.addEventListener('DOMContentLoaded', function() {
    const movementType = document.getElementById('movementType');
    
    function toggleFields() {
        const type = movementType.value;
        
        document.getElementById('productField').style.display = 'none';
        document.getElementById('descriptionField').style.display = 'none';
        document.getElementById('quantityPriceFields').style.display = 'none';
        
        if (type === 'purchase' || type === 'sale') {
            document.getElementById('productField').style.display = 'block';
            document.getElementById('quantityPriceFields').style.display = 'flex';
        } else {
            document.getElementById('descriptionField').style.display = 'block';
        }
    }
    
    movementType.addEventListener('change', toggleFields);
});
</script>
@endpush
@endsection