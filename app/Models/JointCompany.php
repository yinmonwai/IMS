<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JointCompany extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'phone', 'fax', 'email', 'OrganizationType', 'country_id', 'profile_id', 'user_id', 'ShareAmount'];
}
