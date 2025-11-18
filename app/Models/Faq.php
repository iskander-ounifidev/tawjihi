<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faq';

    protected $fillable = [
        'question',
        'answer',
    ];

    public function categorie()
    {
        return $this->belongsTo(\App\Models\CategorieFaq::class, 'categorie_faq_id');
    }
}
