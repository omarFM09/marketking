<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    protected $fillable = [
        'user_id', 'client_id', 'start_date', 'end_date', 'price', 'notes', 'payment_type'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'payment_type' => 'string',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getStatusAttribute(): string
    {
        if (now() > $this->end_date) {
            return 'inactive';
        }
        
        if (now() < $this->start_date) {
            return 'pending';
        }
        
        return 'active';
    }

    public function getDaysRemainingAttribute() {
        $diff = now()->diffInDays($this->end_date, false); // Días con signo (-/+)
        return ($diff < 0) ? '-' : $diff; // Guion si está vencida, días restantes si no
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
