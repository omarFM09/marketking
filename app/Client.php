<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
       'user_id', 'name', 'email', 'phone', 'birthdate', 'dni', 'notes'
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getCurrentMembershipAttribute()
    {
        return $this->memberships()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->current_membership !== null;
    }

    public function getUpcomingBirthdayAttribute(): bool
    {
        $birthdate = $this->birthdate;
        $now = now();
        $nextBirthday = $birthdate->copy()->year($now->year);
        
        if ($nextBirthday->lt($now)) {
            $nextBirthday->addYear();
        }
        
        return $now->diffInDays($nextBirthday) <= 7;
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

