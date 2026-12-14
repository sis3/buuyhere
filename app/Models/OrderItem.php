<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price', // Garder price
        'total', // Garder total
        // Nouveaux champs
        'product_name',
        'options',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'options' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            // Remplir product_name si vide
            if (empty($item->product_name) && $item->product) {
                $item->product_name = $item->product->name;
            }

            // Calculer le total si vide
            if (empty($item->total) && $item->quantity && $item->price) {
                $item->total = $item->quantity * $item->price;
            }
        });

        static::updating(function ($item) {
            // Recalculer le total si quantité ou prix change
            if ($item->isDirty(['quantity', 'price'])) {
                $item->total = $item->quantity * $item->price;
            }
        });
    }

    // Relations - garder les mêmes noms
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Accesseurs existants pour admin
    public function getFormattedPriceAttribute()
    {
        return \App\Support\Money::format($this->price);
    }

    public function getFormattedTotalAttribute()
    {
        return \App\Support\Money::format($this->total);
    }

    // Nouveaux accesseurs pour checkout
    public function getProductNameDisplayAttribute(): string
    {
        return $this->product_name ?? $this->product->name ?? 'Product #' . $this->product_id;
    }

    public function getOptionsDisplayAttribute(): string
    {
        if (empty($this->options) || !is_array($this->options)) {
            return '-';
        }

        $display = [];
        foreach ($this->options as $key => $value) {
            $display[] = ucfirst($key) . ': ' . $value;
        }

        return implode(', ', $display);
    }

    
}
