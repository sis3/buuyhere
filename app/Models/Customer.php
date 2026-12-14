<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getDefaultShippingAddressAttribute()
{
    return $this->addresses()
        ->where('type', 'shipping')
        ->where('is_default', true)
        ->first();
}

public function getDefaultBillingAddressAttribute()
{
    return $this->addresses()
        ->where('type', 'billing')
        ->where('is_default', true)
        ->first();
}


public function addresses()
{
    return $this->hasMany(Address::class);
}

public function orders()
{
    return $this->hasMany(Order::class, 'customer_id');
}

    /** Prénom (premier mot du nom) pour l'affichage dans l'en-tête */
    public function getFirstNameAttribute(): string
    {
        return explode(' ', trim($this->name))[0] ?? $this->name;
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $initials = mb_substr($parts[0] ?? '', 0, 1);
        if (count($parts) > 1) {
            $initials .= mb_substr(end($parts), 0, 1);
        }

        return mb_strtoupper($initials);
    }
}
