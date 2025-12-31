<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Fecha</th>
                <th>Descripcion</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total</th>
                <th>Medio de Pago</th>
            </tr>
        </thead>
        <tbody>
            @forelse($extrasales as $extrasale)
            <tr>
                <td>{{ $extrasale->created_at->format('d/m/Y') }}</td>
                <td>{{ $extrasale->description ?? 'N/A' }}</td>
                <td>{{ $extrasale->quantity }}</td>
                <td>{{ number_format($extrasale->unit_price, 2) }}</td>
                <td class="text-success">S/. {{ number_format($extrasale->total, 2) }}</td>
                <td>{{ $extrasale->payment_type }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No hay ventas registradas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>