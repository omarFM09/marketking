<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';
    protected $fillable = ['user_id','cliente_dni', 'fecha'];

    // Relación con el cliente (asumiendo que el modelo Cliente usa 'dni' como clave)
    public function cliente()
    {
        return $this->belongsTo(Client::class, 'cliente_dni', 'dni');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->user_id = auth()->id();
        });

        static::updating(function ($model) {
            $model->user_id = auth()->id();
        });
    }
}
