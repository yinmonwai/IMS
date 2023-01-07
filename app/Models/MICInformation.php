<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MICInformation extends Model
{
    use HasFactory;

    protected $fillable = ['phone',
        'fax',
        'government',
        'minestry',
        'address
    adminPosition',
        'adminName',
    ];
}
