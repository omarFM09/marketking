<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total</th>
                <th>Medio de Pago</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr>
                <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                <td>{{ $sale->product->name ?? 'N/A' }}</td>
                <td>{{ $sale->quantity }}</td>
                <td>{{ number_format($sale->unit_price, 2) }}</td>
                <td class="text-success">S/. {{ number_format($sale->total, 2) }}</td>
                <td>{{ $sale->payment_type }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No hay ventas registradas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>