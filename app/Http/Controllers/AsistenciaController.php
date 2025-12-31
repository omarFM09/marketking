<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Asistencia;
use App\Client;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    public function registrar(Request $request)
    {
        $request->validate(['dni' => 'required|string']);
        $hoy = Carbon::today()->toDateString();
        // Verificar si ya existe asistencia hoy
        if (Asistencia::where('cliente_dni', $request->dni)->where('fecha', $hoy)->exists()) {
            return back()->with('error', '¡El cliente ya registró asistencia hoy!');
        }
        // Registrar
        Asistencia::create([
            'cliente_dni' => $request->dni,
            'fecha' => $hoy
        ]);
        return back()->with('success', 'Asistencia registrada correctamente.');
    }
    public function mostrar($dni)
    {
        // Verifica si el cliente existe
        if (!Client::where('dni', $dni)->exists()) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
    
        $asistencias = Asistencia::where('cliente_dni', $dni)
            ->whereYear('fecha', Carbon::now()->year)  // Año actual
            ->whereMonth('fecha', Carbon::now()->month) // Mes actual
            ->orderBy('fecha', 'desc')
            ->get(['fecha']);
    
        return response()->json($asistencias);
    }

    public function registrarDesdeIndex(Request $request)
    {
        try {
            $validated = $request->validate([
                'dni' => 'required|string|exists:clients,dni'
            ], [
                'dni.exists' => 'El DNI no existe en nuestros registros.'
            ]);
    
            $hoy = now()->toDateString();
            $cliente = Client::with(['memberships' => function($q) use ($hoy) {
                $q->where('start_date', '<=', $hoy)
                  ->where('end_date', '>=', $hoy);
            }])->where('dni', $request->dni)->first();
    
            // Verificar si ya registró asistencia hoy
            if (Asistencia::where('cliente_dni', $request->dni)->where('fecha', $hoy)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => "{$cliente->name} ya registró asistencia hoy."
                ]);
            }
    
            // Verificar membresía activa
            if ($cliente->memberships->isEmpty()) {
                $ultimaMembresia = $cliente->memberships()
                    ->orderBy('end_date', 'desc')
                    ->first();
    
                $mensaje = "{$cliente->name} no tiene membresía activa. ";
                $mensaje .= $ultimaMembresia 
                    ? "Última membresía venció el {$ultimaMembresia->end_date->format('d/m/Y')}"
                    : 'Nunca ha tenido una membresía';
    
                return response()->json([
                    'success' => false,
                    'message' => $mensaje
                ]);
            }
    
            // Registrar asistencia
            Asistencia::create([
                'cliente_dni' => $request->dni,
                'fecha' => $hoy,
                'user_id' => auth()->id()
            ]);
    
            return response()->json([
                'success' => true,
                'message' => "Asistencia de {$cliente->name} registrada correctamente.",
                'cliente' => $cliente->only(['name', 'dni']),
                'membresia' => $cliente->memberships->first()->only(['start_date', 'end_date'])
            ]);
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first('dni')
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error inesperado: ' . $e->getMessage()
            ], 500);
        }
    }

}
