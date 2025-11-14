<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculty';

    protected $fillable = [
        'code',
        'application_id',
        'faculty_id',
        'name',
        'email',
        'department',
        'assigned_courses',
        'educational_background',
        'date_hired',
        'status',
        'archived',
    ];
}


