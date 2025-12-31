@extends('layouts.appadmin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Reporte Financiero</h2>
    
    <!-- Filtros -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Filtrar por Fechas</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.financial') }}" method="GET">
                <div class="row">
                    <div class="col-md-5">
                        <label>Fecha Inicio</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label>Fecha Fin</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-md-2 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Resultados (solo se muestra si hay fechas) -->
    @if(request()->has('start_date'))
        @include('reports.partials.summary_cards')
        @include('reports.partials.detailed_tables')
    @endif
</div>
@endsection