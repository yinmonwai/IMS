<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileAttachDescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nameMM',
        'group',
        'tag_name',
    ];

    public function attaches()
    {
        return $this->hasMany(ProfileAttatchment::class);
    }
}
