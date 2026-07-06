<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Socials extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'socials';

    protected $fillable = [
        'title',
        'social_id',
        'username',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted_at',
        'deleted_by',
    ];

    public function social_icon()
    {
        return $this->belongsTo(SocialIcons::class, 'social_id', 'id');
    }
}
