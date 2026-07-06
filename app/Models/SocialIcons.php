<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialIcons extends Model
{
    protected $table = 'social_icons';

    protected $fillable = [
        'name',
        'link',
        'icon',
    ];
    public $timestamps = false;

    public function social()
    {
        return $this->hasMany(Socials::class, 'social_id', 'id');
    }
}
