<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentCompany extends Model
{
    use HasFactory;

    protected $fillable = ['CompanyName', 'address', 'EstablishCountry', 'ContactName', 'position', 'phone', 'email'];
}
