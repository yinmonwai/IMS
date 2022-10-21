<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReplyLetterReceiver extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'SendTo', 'CopyTo', 'Description', 'ApproveLetter'];
}
