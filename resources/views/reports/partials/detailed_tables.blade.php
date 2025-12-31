<div class="card shadow">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Detalle de Transacciones</h5>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#sales">Ventas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#purchases">Compras</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#memberships">Membresías</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#extrasales">Ingresos Extras</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#extrapurchases">Egresos Extras</a>
            </li>
        </ul>

        <div class="tab-content mt-3">
            <!-- Pestaña Ventas -->
            <div class="tab-pane fade show active" id="sales">
                @include('reports.partials.tabs.sales_table')
            </div>
            <!-- Pestaña Compras -->
            <div class="tab-pane fade" id="purchases">
                @include('reports.partials.tabs.purchases_table')
            </div>
            <!-- Pestaña Membresías -->
            <div class="tab-pane fade" id="memberships">
                @include('reports.partials.tabs.memberships_table')
            </div>
            <div class="tab-pane fade" id="extrasales">
                @include('reports.partials.tabs.extra_sales_table')
            </div>
            <div class="tab-pane fade" id="extrapurchases">
                @include('reports.partials.tabs.extra_purchases_table')
            </div>
        </div>
    </div>
</div>