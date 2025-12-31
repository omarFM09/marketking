@extends('layouts.appadmin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Dashboard</h4>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <p class="mb-4">Bienvenido al panel de administración</p>
                    
                    <!-- Sección de Alertas -->
                    <div class="row">
                        <!-- Productos con bajo stock -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0">Productos con bajo stock (5 o menos)</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                    $lowStockProducts = App\Product::with([
    'movements' => function($query) {
        $query->selectRaw('product_id, 
            SUM(CASE WHEN type = "purchase" THEN quantity ELSE 0 END) as purchases,
            SUM(CASE WHEN type = "sale" THEN quantity ELSE 0 END) as sales')
            ->groupBy('product_id');
    }
])->get()->map(function($product) {
    $product->current_stock = ($product->movements->first()->purchases ?? 0) - ($product->movements->first()->sales ?? 0);
    return $product;
})->where('current_stock', '<=', 5)->sortBy('current_stock');
                                    @endphp
                                    
                                    @if($lowStockProducts->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Producto</th>
                                                        <th class="text-end">Stock Actual</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($lowStockProducts as $product)
                                                    <tr>
                                                        <td>{{ $product->name }}</td>
                                                        <td class="text-end">
                                                            <span class="badge bg-{{ $product->current_stock <= 0 ? 'danger' : 'warning' }}">
                                                                {{ $product->current_stock }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-success mb-0">
                                            No hay productos con stock bajo actualmente
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Clientes con membresías por vencer -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0">Membresías por vencer (próximos 7 días)</h5>
                                </div>
                                <div class="card-body">
                                @php
                $expiringMemberships = App\Client::with(['memberships' => function($query) {
                    $query->where('end_date', '>=', now()) // Solo membresías no vencidas
                          ->where('end_date', '<=', now()->addDays(7)) // Próximos 7 días
                          ->orderBy('end_date', 'asc'); // Ordenar por la más próxima
                }])
                ->whereHas('memberships', function($query) {
                    $query->where('end_date', '>=', now())
                          ->where('end_date', '<=', now()->addDays(7));
                })
                ->get()
                ->filter(function($client) {
                    return $client->memberships->isNotEmpty(); // Filtrar clientes con membresías válidas
                });
            @endphp
                                    
                                    @if($expiringMemberships->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Cliente</th>
                                                        <th>Vence en</th>
                                                        <th class="text-end">Fecha Fin</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                            @foreach($expiringMemberships as $client)
                                @php
                                    $nextMembership = $client->memberships->first();
                                @endphp
                                <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>
                                        {{ now()->diffInDays($nextMembership->end_date) }} días
                                    </td>
                                    <td class="text-end">
                                        {{ $nextMembership->end_date->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-success mb-0">
                                            No hay membresías por vencer en los próximos 7 días
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Segunda fila de secciones -->
                    <div class="row">
                        <!-- Clientes con membresías activas -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">Clientes con membresías activas</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $activeMemberships = App\Client::with('memberships')
                                            ->whereHas('memberships', function($query) {
                                                $query->where('end_date', '>=', now());
                                            })
                                            ->get()
                                            ->sortBy('name');
                                    @endphp
                                    
                                    @if($activeMemberships->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Cliente</th>
                                                        <th class="text-end">Membresías</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($activeMemberships as $client)
                                                    <tr>
                                                        <td>{{ $client->name }}</td>
                                                        <td class="text-end">
                                                            {{ $client->memberships->where('end_date', '>=', now())->count() }}
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-warning mb-0">
                                            No hay clientes con membresías activas
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Clientes próximos a cumplir años -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">Cumpleaños próximos (7 días)</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $upcomingBirthdays = App\Client::whereRaw(
                                            "DATE_FORMAT(birthdate, '%m-%d') BETWEEN DATE_FORMAT(NOW(), '%m-%d') AND DATE_FORMAT(DATE_ADD(NOW(), INTERVAL 7 DAY), '%m-%d')"
                                        )->orderByRaw("DATE_FORMAT(birthdate, '%m-%d')")->get();
                                    @endphp
                                    
                                    @if($upcomingBirthdays->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Cliente</th>
                                                        <th>Fecha</th>
                                                        <th class="text-end">Días faltantes</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($upcomingBirthdays as $client)
                                                    <tr>
                                                        <td>{{ $client->name }}</td>
                                                        <td>
                                                            {{ $client->birthdate->format('d/m') }}
                                                            ({{ $client->birthdate->diffInYears() + 1 }} años)
                                                        </td>
                                                        <td class="text-end">
                                                            @php
                                                                $nextBirthday = $client->birthdate->copy()->year(now()->year);
                                                                if ($nextBirthday < now()) {
                                                                    $nextBirthday->addYear();
                                                                }
                                                                echo now()->diffInDays($nextBirthday);
                                                            @endphp días
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-success mb-0">
                                            No hay cumpleaños en los próximos 7 días
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection