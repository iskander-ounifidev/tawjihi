<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_name',
        'student_photo',
        'title',
        'content',
        'orientation_field',
        'level',
        'published',
        'submitted_at'
    ];
}
