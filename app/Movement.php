<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movement extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'type', 'payment_type', 'quantity', 
        'unit_price', 'total', 'description'
    ];
    protected $casts = [
        'payment_type' => 'string'
    ];
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Actualizar stock cuando se crea un movimiento
    protected static function boot()
    {
        parent::boot();
        
        static::created(function($movement) {
            if ($movement->product) {
                $movement->product->stock = $movement->product->calculateStock();
                $movement->product->save();
            }
        });
        static::creating(function ($model) {
            $model->user_id = auth()->id();
        });
    
        static::updating(function ($model) {
            $model->user_id = auth()->id();
        });
    
    }
}
