<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug'
    ];

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'post_category');
    }

    // Ajout relation "parent" (catégorie parente)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Ajout relation "children" (sous-catégories)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
