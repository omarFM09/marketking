<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'stock'];
    
    public function movements()
    {
        return $this->hasMany(Movement::class);
    }
    public function getStockAttribute()
    {
        return $this->movements()
            ->where('type', 'purchase')
            ->sum('quantity') - 
            $this->movements()
            ->where('type', 'sale')
            ->sum('quantity');
    }
    // Calcular stock actual
    public function calculateStock(): int
    {
        $purchases = $this->movements()->where('type', 'purchase')->sum('quantity');
        $sales = $this->movements()->where('type', 'sale')->sum('quantity');
        return $purchases - $sales;
    }
    
    // Actualizar stock automáticamente
    protected static function boot()
    {
        parent::boot();
        
        static::updated(function($product) {
            // Evitar bucle infinito
            if ($product->isDirty('stock')) {
                return;
            }
            
            $product->stock = $product->calculateStock();
            
            // Alternativa 1: Desactivar timestamps
            $originalTimestamps = $product->timestamps;
            $product->timestamps = false;
            $product->save();
            $product->timestamps = $originalTimestamps;
            
            // Alternativa 2: Usar update directo (sin eventos)
            // $product->newQuery()->where('id', $product->id)->update(['stock' => $product->stock]);
        });
    }
}
