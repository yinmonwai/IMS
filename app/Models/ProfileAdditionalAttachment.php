<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileAdditionalAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'user_id',
        'description',
        'file_path',
        'file_size',
        'group',
    ];
}
