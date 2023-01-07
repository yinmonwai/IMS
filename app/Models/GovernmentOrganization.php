<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GovernmentOrganization extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'MinistryName', 'address', 'phone', 'fax', 'email'];
}
