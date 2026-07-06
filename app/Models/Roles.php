<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'name',
        'point',
    ];

    public $timestamps = false;

    public function student_roles()
    {
        return $this->hasMany(StudentRoles::class, 'role_id', 'id');
    }
}
