<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studinfo extends Model
{
    protected $table = 'students';
    
    protected $fillable = [
        'student_no',
        'full_name',
        'course',
        'age',
        'photo',
    ];

    protected $casts = [
        'age' => 'integer',
    ];
}
