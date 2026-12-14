<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImageProductkghgkhghj extends Model
{
    use HasFactory;

    protected $table = 'image_products';

    protected $fillable = [
        'product_id',
        'url',
        'alt_text',
        'position',
        'is_main',
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'position' => 'integer',
    ];

    protected $appends = [
        'full_url',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getFullUrlAttribute()
    {
        return asset('storage/' . $this->url);
    }
}
