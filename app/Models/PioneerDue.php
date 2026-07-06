<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PioneerDue extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pioneer_dues';

    protected $fillable = [
        'student_code',
        'amount',
        'year',
        'note',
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
}
