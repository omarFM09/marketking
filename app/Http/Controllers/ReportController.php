<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Movement;
use App\Membership;
use App\Client;

class ReportController extends Controller
{
    public function financialReport(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        // Si no hay fechas, mostrar solo el formulario
        if (!$start_date || !$end_date) {
            return view('reports.financial');
        }

        // Cálculos principales
        $total_income_sale = Movement::where('type', 'sale')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_income_sale_cash = Movement::where('type', 'sale')
            ->where('payment_type', 'efectivo')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_income_sale_yape = Movement::where('type', 'sale')
            ->where('payment_type', 'yape')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');

        $total_income = Movement::where('type', 'income')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_income_cash = Movement::where('type', 'income')
            ->where('payment_type', 'efectivo')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_income_yape = Movement::where('type', 'income')
            ->where('payment_type', 'yape')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
 

        $total_purchase_expenses = Movement::where('type', 'purchase')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_purchase_expenses_cash = Movement::where('type', 'purchase')
            ->where('payment_type', 'efectivo')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_purchase_expenses_yape = Movement::where('type', 'purchase')
            ->where('payment_type', 'yape')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');

        $total_expenses = Movement::where('type', 'expense')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_expenses_cash = Movement::where('type', 'expense')
            ->where('payment_type', 'efectivo')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');
        $total_expenses_yape = Movement::where('type', 'expense')
            ->where('payment_type', 'yape')
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('total');

        $total_memberships = Membership::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->sum('price');
        $total_memberships_cash = Membership::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->where('payment_type', 'efectivo')
            ->sum('price');
        $total_memberships_yape = Membership::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->where('payment_type', 'yape')
            ->sum('price');

        $new_customers = Client::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->count();

        $balance = ($total_income_sale + $total_income + $total_memberships) - ($total_purchase_expenses + $total_expenses);
        
        
        $total_ingresos_cash = $total_income_sale_cash + $total_income_cash + $total_memberships_cash;
        $total_ingresos_yape = $total_income_sale_yape + $total_income_yape + $total_memberships_yape;
        $total_egresos_cash = $total_purchase_expenses_cash + $total_expenses_cash ;
        $total_egresos_yape = $total_purchase_expenses_yape + $total_expenses_yape;
        // Datos para tablas detalladas
        $sales = Movement::with(['product']) // Solo carga la relación con producto
            ->where('type', 'sale') // Filtra por tipo venta
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->get();
        $extrasales = Movement::
            where('type', 'income') // Filtra por tipo venta
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->get();
        
        $purchases = Movement::with(['product']) // Solo carga la relación con producto
            ->where('type', 'purchase') // Filtra por tipo compra
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->get();
        $extrapurchases = Movement::
            where('type', 'expense') // Filtra por tipo venta
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->get();

        $memberships = Membership::with(['client']) // Asumiendo que Membership tiene relación con Customer
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])
            ->get();

        return view('reports.financial', compact(
            'start_date', 'end_date',
            'total_income', 'total_income_cash', 'total_income_yape', 
            'total_income_sale','total_income_sale_cash','total_income_sale_yape', 
            'total_expenses', 'total_expenses_cash', 'total_expenses_yape',
            'total_purchase_expenses', 'total_purchase_expenses_cash', 'total_purchase_expenses_yape',
            'total_memberships', 'total_memberships_cash', 'total_memberships_yape',
            'new_customers',
            'balance', 'sales', 'purchases', 'extrasales', 'extrapurchases',
            'memberships',
            'total_ingresos_cash', 'total_ingresos_yape', 'total_egresos_cash', 'total_egresos_yape'
        ));
    }
}
