<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendances extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendances';

    protected $fillable = [
        'student_code',
        'activity_id',
        'location',
        'status',
        'school_year',
        'semester',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];
    public function student()
    {
        return $this->belongsTo(Students::class, 'student_code', 'student_code');
    }

    public function activity()
    {
        return $this->belongsTo(Activities::class, 'activity_id', 'id');
    }
}
