<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-{{ $balance >= 0 ? 'success' : 'danger' }}">
            <div class="card-body text-center">
                <h4>
                    Periodo: {{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}
                </h4>
                <h3 class="mt-2">
                    Balance: 
                    <span class="text-{{ $balance >= 0 ? 'success' : 'danger' }}">
                        S/ .{{ number_format($balance, 2) }}
                    </span>
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
<div class="col-md-3">
    <div class="card bg-white" style="
        border-left: 4px solid #28a745;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    ">
        <div class="card-body p-2">
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                    <h6 class="text-muted mb-1" style="font-size: 0.9rem;">Ingresos (Ventas)</h6>
                    <h4 class="text-success mb-0" style="font-weight: 500; font-size: 1.4rem;">
                        S/. {{ number_format($total_income_sale, 2) }}
                    </h4>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                        <!-- Efectivo -->
                        <div class="mb-1">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_income_sale_cash, 2) }}
                                </div>
                           
                        </div>
                        
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_income_sale_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-md-3">
    <div class="card bg-danger text-white">
        <div class="card-body p-2 text-white">
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                    <h6 class=" mb-1" style="font-size: 0.9rem;">Ingresos (Extras)</h6>
                    <h4 class="mb-0" style="font-weight: 500; font-size: 1.4rem;">
                        S/. {{ number_format($total_income, 2) }}
                    </h4>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                        <!-- Efectivo -->
                        <div class="mb-1">
                            <div class="d-flex align-items-center text-white">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span>
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_income_cash, 2) }}
                                </div>
                        </div>
                        
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_income_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-md-3">
    <div class="card bg-white" style=" border-left: 4px solid #ff6b6b; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); ">
        <div class="card-body p-2">
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                    <h6 class="text-muted mb-1" style="font-size: 0.9rem;">Egresos (Compras)</h6>
                    <h4 class="text-success mb-0" style="font-weight: 500; font-size: 1.4rem;">
                        S/. {{ number_format($total_purchase_expenses, 2) }}
                    </h4>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                        <!-- Efectivo -->
                        <div class="mb-1">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span>
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_purchase_expenses_cash, 2) }}
                                </div>
                        </div>
                        
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_purchase_expenses_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-md-3">
    <div class="card bg-danger text-white">
        <div class="card-body p-2 text-white">
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                    <h6 class=" mb-1" style="font-size: 0.9rem;">Egresos (extras)</h6>
                    <h4 class="mb-0" style="font-weight: 500; font-size: 1.4rem;">
                        S/. {{ number_format($total_expenses, 2) }}
                    </h4>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                        <!-- Efectivo -->
                        <div class="mb-1">
                            <div class="d-flex align-items-center text-white">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span>
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_expenses_cash, 2) }}
                                </div>
                        </div>
                        
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_expenses_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card bg-info text-white">
        <div class="card-body p-2 text-white">
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                    <h6 class=" mb-1" style="font-size: 0.9rem;">Membresías</h6>
                    <h4 class="mb-0" style="font-weight: 500; font-size: 1.4rem;">
                        S/. {{ number_format($total_memberships, 2) }}
                    </h4>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                        <!-- Efectivo -->
                        <div class="mb-1">
                            <div class="d-flex align-items-center text-white">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span>
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_memberships_cash, 2) }}
                                </div>
                        </div>
                        
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_memberships_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h6>Clientes Nuevos</h6>
                <h4>{{ $new_customers }}</h4>
            </div>
        </div>
    </div>


    <div class="col-md-3">
    <div class="card bg-white" style="
        border-left: 4px solid #28a745;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    ">
        <div class="card-body p-2">
            TOTAL INGRESOS
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                <div class="mb-1">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_ingresos_cash, 2) }}
                                </div>
                           
                        </div>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                      
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_ingresos_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-md-3">
    <div class="card bg-white" style=" border-left: 4px solid #ff6b6b; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); ">
        <div class="card-body p-2">
            TOTAL EGRESOS
            <div class="row">
                <!-- Lado izquierdo (Título y total) -->
                <div class="col-6 border-end" style="display: flex; flex-direction: column; justify-content: center;">
                <div class="mb-1">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-money-bill-wave text-success me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Efectivo:</span>
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_egresos_cash, 2) }}
                                </div>
                        </div>
                </div>
                
                <!-- Lado derecho (Desglose por tipo de pago) -->
                <div class="col-6">
                    <div class="d-flex flex-column">
                        <!-- Efectivo -->
                 
                        
                        <!-- Yape -->
                        <div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-mobile-alt text-info me-1" style="font-size: 0.8rem;"></i>
                                <span style="font-size: 0.8rem;">Yape:</span> 
                                
                            </div>
                            <div class="text-end" style="font-weight: 500; font-size: 0.95rem;">
                                    S/. {{ number_format($total_egresos_yape, 2) }}
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


</div>