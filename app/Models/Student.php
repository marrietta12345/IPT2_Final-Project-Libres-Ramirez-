<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_no',
        'school_id',
        'name',
        'email',
        'course',
        'dept',
        'department',
        'year_level',
        'entry_date',
        'status',
        'archived',
    ];
}


