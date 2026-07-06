<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'setting';

    protected $fillable = [
        'title',
        'email',
        'favicon',
        'metaDescription',
        'metaKeywords',
        'metaImage',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];
}
