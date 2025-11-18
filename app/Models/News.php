<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'image', 'category_id', 'author_id', 'published_at'
    ];

    public function category()
    {
        return $this->belongsTo(\App\Models\NewsCategory::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }
}
