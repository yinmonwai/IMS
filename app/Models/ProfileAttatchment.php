<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileAttatchment extends Model
{
    use HasFactory;

    protected $fillable = ['profile_id', 'user_id', 'profile_attach_description_id', 'attach_description_id', 'FilePath', 'FileSize'];

    public function attach_description()
    {
        return $this->belongsTo(AttachDescription::class, 'attach_description_id', 'id');
    }

    public function profile_attach_description()
    {
        return $this->belongsTo(ProfileAttachDescription::class, 'profile_attach_description_id', 'id');
    }
}
