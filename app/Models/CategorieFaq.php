<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategorieFaq extends Model
{
    protected $table = 'categorie_faq';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function faqs()
    {
        return $this->hasMany(\App\Models\Faq::class, 'categorie_faq_id');
    }
}
