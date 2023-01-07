<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AskQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'ChangeType', 'IsChangeRaw', 'IsChangeMachine', 'IsChangeInv', 'IsChangeEmployee', 'IsChangeShare'];
}
