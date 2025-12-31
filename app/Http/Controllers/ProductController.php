<?php

namespace App\Http\Controllers;

use App\Product;
use App\Movement;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $movementSums = Movement::selectRaw('
        product_id,
        SUM(CASE WHEN type = "purchase" THEN quantity ELSE 0 END) as purchases,
        SUM(CASE WHEN type = "sale" THEN quantity ELSE 0 END) as sales
        ')
        ->groupBy('product_id')
        ->get()
        ->keyBy('product_id');
        
        // Luego obtenemos los productos
        $products = Product::all()->map(function($product) use ($movementSums) {
            $sums = $movementSums->get($product->id);
            $product->stock = ($sums->purchases ?? 0) - ($sums->sales ?? 0);
            return $product;
        });
        $movements = Movement::latest()->paginate(20);
        return view('products.index', compact('products', 'movements'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:products']);
        
        Product::create($request->only('name'));
        
        return back()->with('success', 'Producto creado');
    }

    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        //
    }

    public function update(Request $request, Product $product)
    {
        //
    }

    public function destroy(Product $product)
    {
        //
    }
}
