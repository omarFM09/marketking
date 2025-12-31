<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Monto</th>
                <th>Medio de Pago</th>
            </tr>
        </thead>
        <tbody>
            @forelse($memberships as $membership)
            <tr>
                <td>{{ $membership->created_at->format('d/m/Y') }}</td>
                <td>{{ $membership->client->name ?? 'N/A' }}</td>
                <td class="text-info">S/. {{ number_format($membership->price, 2) }}</td>
                <td>{{ $membership->payment_type }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No hay membresías registradas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>