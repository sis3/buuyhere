<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'published',
        'user_id',
    ]; 

    protected $casts = [
        'published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getImageUrlAttribute()
    {
        return \App\Support\Media::url($this->image, ['images/articles/', 'storage/articles/']);
    }

    public function getExcerptAttribute($length = 150)
    {
        return str(strip_tags($this->content))->limit($length);
    }
}
