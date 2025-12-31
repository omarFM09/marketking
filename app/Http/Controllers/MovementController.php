<?php

namespace App\Http\Controllers;

use App\Movement;
use App\Product;
use Illuminate\Http\Request;

class MovementController extends Controller
{

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $rules = [
            'type' => 'required|in:purchase,sale,income,expense',
            'payment_type' => 'required|in:efectivo,yape',
            'total' => 'required|numeric',
        ];
        if (in_array($request->type, ['purchase', 'sale'])) {
            $rules['product_id'] = 'required|exists:products,id';
            $rules['quantity'] = 'required';
        } else {
            $rules['description'] = 'required|string|max:255';
            $rules['quantity'] = 'required';
        }
        $validated = $request->validate($rules);
        $movementData = [
            'type' => $validated['type'],
            'payment_type' => $validated['payment_type'],
            'total' => $validated['total'], // Usamos directamente el total
        ];
        if (in_array($validated['type'], ['purchase', 'sale'])) {
            $product = Product::find($validated['product_id']);
            $movementData['product_id'] = $validated['product_id'];
            $movementData['quantity'] = $validated['quantity'];
            $movementData['unit_price'] = $validated['total'] / $validated['quantity'];
            $movementData['description'] = ($validated['type'] == 'purchase' ? 'Compra' : 'Venta') 
                                         . " de {$validated['quantity']} {$product->name}";
        } else {
            $movementData['description'] = $validated['description'];
            $movementData['unit_price'] = $validated['total'];
            $movementData['total'] = $validated['total'];
            $movementData['quantity'] = $validated['quantity'];
        }
        Movement::create($movementData);
        return redirect()->back()
            ->with('success', 'Movimiento registrado correctamente');
    }


    public function show(Movement $movement)
    {
        //
    }

    public function edit(Movement $movement)
    {
        $products = Product::all(); // Para el dropdown de productos si es compra/venta
        return view('movements.edit', compact('movement', 'products'));
    }

    public function update(Request $request, Movement $movement)
    {
        $rules = [
            'type' => 'required|in:purchase,sale,income,expense',
            'total' => 'required',
        ];
    
        if (in_array($request->type, ['purchase', 'sale'])) {
            $rules['product_id'] = 'required|exists:products,id';
            $rules['quantity'] = 'required';
        } else {
            $rules['description'] = 'required|string|max:255';
            $rules['quantity'] = 'required';
        }
    
        $validated = $request->validate($rules);
    
        $movementData = [
            'type' => $validated['type'],
            'total' => $validated['total'],
        ];
    
        if (in_array($validated['type'], ['purchase', 'sale'])) {
            $product = Product::find($validated['product_id']);
            $movementData['product_id'] = $validated['product_id'];
            $movementData['quantity'] = $validated['quantity'];
            $movementData['unit_price'] = $validated['total'] / $validated['quantity'];
            $movementData['description'] = ($validated['type'] == 'purchase' ? 'Compra' : 'Venta') 
                                         . " de {$validated['quantity']} {$product->name}";
        } else {
            $movementData['description'] = $validated['description'];
            $movementData['unit_price'] = $validated['total'];
            $movementData['quantity'] = $validated['quantity'];
        }
    
        $movement->update($movementData);
    
        return redirect()->route('products.index')
            ->with('success', 'Movimiento actualizado correctamente');
    }

    public function destroy(Movement $movement)
    {
        //
    }
}
