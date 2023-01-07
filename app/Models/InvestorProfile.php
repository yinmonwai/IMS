<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorProfile extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'nationality_id', 'position', 'user_id', 'profile_id'];
}
