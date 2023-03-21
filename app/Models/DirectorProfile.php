<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectorProfile extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'user_id', 'profile_id', 'address', 'nationality', 'nrcandpassport', 'nationality_id'];

    public function nationality()
    {
        return $this->belongsTo(Nationality::class);
    }
}
