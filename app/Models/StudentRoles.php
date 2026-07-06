<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentRoles extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'student_roles';

    protected $fillable = [
        'role_id',
        'student_code',
        'email',
        'phone',
        'status',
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

    public function role()
    {
        return $this->belongsTo(Roles::class, 'role_id', 'id');
    }
}
