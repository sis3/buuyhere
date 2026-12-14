<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'address',
        'city',
        'postal_code',
        'country',
        'phone',
        'email',
        'latitude',
        'longitude',
        'image',
        'is_active',
        'opening_time',
        'closing_time',
        'opening_days',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'opening_days' => 'array',
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
    ];

    public function getFullAddressAttribute()
    {
        return "{$this->address}, {$this->postal_code} {$this->city}, {$this->country}";
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/default-shop.jpg');
    }

    public function getOpeningHoursAttribute()
    {
        if (!$this->opening_time || !$this->closing_time) {
            return null;
        }

        return $this->opening_time->format('H:i') . ' - ' . $this->closing_time->format('H:i');
    }

    public function getOpeningDaysFormattedAttribute()
    {
        if (!$this->opening_days) {
            return null;
        }

        $days = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche',
        ];

        return collect($this->opening_days)
            ->map(fn($day) => $days[$day] ?? $day)
            ->join(', ');
    }

    public function getCoordinatesAttribute()
    {
        if ($this->latitude && $this->longitude) {
            return ['lat' => $this->latitude, 'lng' => $this->longitude];
        }
        return null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
