<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SendBack extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'SendBackDate', 'SendBackLetterNo', 'SendBackComment'];
}
