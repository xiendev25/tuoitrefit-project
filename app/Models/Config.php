<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    protected $table = 'config';

    protected $fillable = [
        'youth_union_fee',
        'student_association_fee',
        'youth_Project_fee',
        'semester',
        'school_year',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];
}
