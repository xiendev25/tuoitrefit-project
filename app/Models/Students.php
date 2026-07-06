<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Students extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'students';

    protected $fillable = [
        'student_code',
        'full_name',
        'class',
        'llct_number',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];

    public function student_roles()
    {
        return $this->belongsTo(StudentRoles::class, 'student_code', 'student_code');
    }

    public function attendance()
    {
        return $this->hasMany(Attendances::class, 'student_code', 'student_code');
    }

    public function pioneer_due()
    {
        return $this->belongsTo(PioneerDue::class, 'student_code', 'student_code');
    }
}
