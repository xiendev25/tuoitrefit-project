<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;


class Menus extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'menus';

    protected $fillable = [
        'title',
        'link',
        'icon',
        'position',
        'parent_id',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];

    public function parent()
    {
        return $this->belongsTo(Menus::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(Menus::class, 'parent_id');
    }
}
