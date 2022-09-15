<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SendBackHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'ApplyTimes', 'SendBackDate', 'SendBackComment', 'sendbackAdmin_id', 'sendbackRank_id'];


}
