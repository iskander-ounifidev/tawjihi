<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'image', 'author_id', 'published_at'
    ];

    // Pour permettre l'upload d'image (champ image = chemin relatif)
    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(\App\Models\Category::class, 'post_category');
    }

    // Accesseur pour obtenir l'URL publique de l'image
    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
